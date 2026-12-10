<?php
// Désinscription de l'utilisateur connecté à un événement.
// Reçoit le formulaire « Annuler mon inscription » (champ inscription_id) de evenement.php
// ou de mes-inscriptions.php (champ retour = "mes-inscriptions"), passe l'inscription
// en « annulée », libère la place pour la première personne en liste d'attente,
// puis renvoie vers la page d'origine avec un message.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

$utilisateurConnecte = exiger_connexion($utilisateurConnecte);

// Seul l'envoi du formulaire est accepté
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mes-inscriptions.php');
    exit;
}

$idInscription = (int) ($_POST['inscription_id'] ?? 0);
$idUtilisateur = (int) $utilisateurConnecte['id_utilisateur'];
$retourMesInscriptions = ($_POST['retour'] ?? '') === 'mes-inscriptions';

// Mémorise le message à afficher, puis retourne sur la page d'origine.
function retour_desinscription(bool $versMesInscriptions, int $idEvenement, string $type, string $message): void
{
    if ($versMesInscriptions || $idEvenement === 0) {
        $_SESSION['message_mes_inscriptions'] = ['type' => $type, 'texte' => $message];
        header('Location: mes-inscriptions.php');
    } else {
        $_SESSION['message_evenement'] = ['type' => $type, 'texte' => $message];
        header('Location: evenement.php?id=' . $idEvenement);
    }
    exit;
}

$idEvenement = 0;
$placeLiberee = false;

try {
    $pdo->beginTransaction();

    // L'inscription doit appartenir à l'utilisateur connecté
    $req = $pdo->prepare(
        'SELECT id_inscription, id_evenement, statut_inscription
         FROM inscription
         WHERE id_inscription = :id AND id_utilisateur = :u'
    );
    $req->execute([':id' => $idInscription, ':u' => $idUtilisateur]);
    $inscription = $req->fetch();

    if (!$inscription) {
        $pdo->rollBack();
        retour_desinscription(true, 0, 'error', 'Inscription introuvable.');
    }
    $idEvenement = (int) $inscription['id_evenement'];

    // FOR UPDATE verrouille l'événement : aucune autre inscription ne peut prendre
    // la place libérée pendant qu'on choisit qui la récupère.
    $req = $pdo->prepare('SELECT date_debut, nb_places FROM evenement WHERE id_evenement = :e FOR UPDATE');
    $req->execute([':e' => $idEvenement]);
    $evenement = $req->fetch();

    if ($inscription['statut_inscription'] === 'annulee') {
        $pdo->rollBack();
        retour_desinscription($retourMesInscriptions, $idEvenement, 'error', 'Cette inscription est déjà annulée.');
    }

    if (new DateTime($evenement['date_debut']) <= new DateTime()) {
        $pdo->rollBack();
        retour_desinscription($retourMesInscriptions, $idEvenement, 'error', "L'événement a déjà commencé, il n'est plus possible de se désinscrire.");
    }

    $req = $pdo->prepare('UPDATE inscription SET statut_inscription = \'annulee\' WHERE id_inscription = :id');
    $req->execute([':id' => $idInscription]);

    // Une place confirmée se libère : la première personne de la liste d'attente
    // (inscrite le plus tôt) la récupère, s'il reste bien une place.
    if ($inscription['statut_inscription'] === 'confirmee') {
        $req = $pdo->prepare('SELECT COUNT(*) FROM inscription WHERE id_evenement = :e AND statut_inscription = \'confirmee\'');
        $req->execute([':e' => $idEvenement]);

        if ((int) $req->fetchColumn() < (int) $evenement['nb_places']) {
            $req = $pdo->prepare(
                'SELECT id_inscription FROM inscription
                 WHERE id_evenement = :e AND statut_inscription = \'liste_attente\'
                 ORDER BY date_inscription, id_inscription
                 LIMIT 1'
            );
            $req->execute([':e' => $idEvenement]);
            $suivant = $req->fetchColumn();

            if ($suivant) {
                $req = $pdo->prepare('UPDATE inscription SET statut_inscription = \'confirmee\' WHERE id_inscription = :id');
                $req->execute([':id' => $suivant]);
                $placeLiberee = true;
            }
        }
    }

    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erreur désinscription : ' . $ex->getMessage());
    retour_desinscription($retourMesInscriptions, $idEvenement, 'error', 'Une erreur est survenue, la désinscription a échoué.');
}

retour_desinscription(
    $retourMesInscriptions,
    $idEvenement,
    'success',
    'Votre inscription a bien été annulée.' . ($placeLiberee ? " Votre place a été attribuée à la première personne de la liste d'attente." : '')
);
