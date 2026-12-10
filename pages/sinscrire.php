<?php
// Inscription de l'utilisateur connecté à un événement.
// Reçoit le formulaire « S'inscrire » de evenement.php (champ evenement_id),
// enregistre l'inscription puis renvoie vers la page de l'événement avec un message.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

$utilisateurConnecte = exiger_connexion($utilisateurConnecte);

// Seul l'envoi du formulaire est accepté
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: agenda.php');
    exit;
}

$idEvenement = (int) ($_POST['evenement_id'] ?? 0);
$idUtilisateur = (int) $utilisateurConnecte['id_utilisateur'];

// Mémorise le message à afficher sur la page de l'événement, puis y retourne.
function retour_evenement(int $idEvenement, string $type, string $message): void
{
    $_SESSION['message_evenement'] = ['type' => $type, 'texte' => $message];
    header('Location: evenement.php?id=' . $idEvenement);
    exit;
}

// Statut de la nouvelle inscription, fixé plus bas selon les places restantes
$statut = 'confirmee';

try {
    // Transaction : le nombre de places est vérifié et l'inscription enregistrée
    // en une seule fois, pour éviter que deux personnes prennent la dernière place.
    $pdo->beginTransaction();

    // FOR UPDATE verrouille la ligne de l'événement jusqu'à la fin de la transaction
    $req = $pdo->prepare(
        'SELECT id_evenement, date_debut, nb_places, reserve_majeurs, statut_evenement
         FROM evenement WHERE id_evenement = :id FOR UPDATE'
    );
    $req->execute([':id' => $idEvenement]);
    $evenement = $req->fetch();

    if (!$evenement) {
        $pdo->rollBack();
        header('Location: agenda.php');
        exit;
    }

    if ($evenement['statut_evenement'] !== 'publie') {
        $pdo->rollBack();
        retour_evenement($idEvenement, 'error', "Les inscriptions ne sont pas ouvertes pour cet événement.");
    }

    if (new DateTime($evenement['date_debut']) <= new DateTime()) {
        $pdo->rollBack();
        retour_evenement($idEvenement, 'error', 'Cet événement a déjà commencé, il n\'est plus possible de s\'y inscrire.');
    }

    // Âge à la date de l'événement (et non à aujourd'hui)
    if ($evenement['reserve_majeurs']) {
        $age = (new DateTime($utilisateurConnecte['date_naissance']))->diff(new DateTime($evenement['date_debut']))->y;
        if ($age < 18) {
            $pdo->rollBack();
            retour_evenement($idEvenement, 'error', 'Cet événement est réservé aux personnes majeures.');
        }
    }

    // Inscription existante ? (une seule ligne possible par utilisateur et par événement)
    $req = $pdo->prepare('SELECT id_inscription, statut_inscription FROM inscription WHERE id_utilisateur = :u AND id_evenement = :e');
    $req->execute([':u' => $idUtilisateur, ':e' => $idEvenement]);
    $inscription = $req->fetch();

    if ($inscription && $inscription['statut_inscription'] !== 'annulee') {
        $pdo->rollBack();
        retour_evenement($idEvenement, 'error', 'Vous êtes déjà inscrit à cet événement.');
    }

    // Places restantes : confirmée s'il en reste, sinon liste d'attente
    $req = $pdo->prepare('SELECT COUNT(*) FROM inscription WHERE id_evenement = :e AND statut_inscription = \'confirmee\'');
    $req->execute([':e' => $idEvenement]);
    $statut = (int) $req->fetchColumn() < (int) $evenement['nb_places'] ? 'confirmee' : 'liste_attente';

    if ($inscription) {
        // Réinscription après une annulation : on réutilise la ligne existante,
        // avec une nouvelle date (la personne repasse en fin de liste d'attente).
        $req = $pdo->prepare('UPDATE inscription SET statut_inscription = :s, date_inscription = NOW() WHERE id_inscription = :id');
        $req->execute([':s' => $statut, ':id' => $inscription['id_inscription']]);
    } else {
        $req = $pdo->prepare('INSERT INTO inscription (id_utilisateur, id_evenement, statut_inscription) VALUES (:u, :e, :s)');
        $req->execute([':u' => $idUtilisateur, ':e' => $idEvenement, ':s' => $statut]);
    }

    $pdo->commit();
} catch (PDOException $ex) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log('Erreur inscription événement : ' . $ex->getMessage());
    retour_evenement($idEvenement, 'error', "Une erreur est survenue, l'inscription a échoué.");
}

retour_evenement(
    $idEvenement,
    'success',
    $statut === 'confirmee'
        ? 'Votre inscription est confirmée.'
        : "L'événement est complet : vous êtes inscrit sur la liste d'attente."
);
