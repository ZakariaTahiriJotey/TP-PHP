<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/validation.php';
// Page réservée aux organisateurs et administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'organisateur', 'administrateur');

// Catégories et lieux proposés dans les listes déroulantes
$categories = $pdo->query('SELECT id_categorie, nom_categorie FROM categorie ORDER BY nom_categorie')->fetchAll();
$lieux = $pdo->query('SELECT id_lieu, nom_lieu, capacite_max FROM lieu ORDER BY nom_lieu')->fetchAll();

// Événement à modifier : modifier-evenement.php?id=ID (ou champ caché evenement_id à l'envoi)
$idEvenement = (int) ($_POST['evenement_id'] ?? $_GET['id'] ?? 0);
$req = $pdo->prepare('SELECT * FROM evenement WHERE id_evenement = :id');
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

if (!$evenement) {
    afficher_erreur($utilisateurConnecte, 404, 'Événement introuvable', 'Cet événement n\'existe pas.');
}
// Seuls l'organisateur de l'événement et les administrateurs peuvent le modifier
if ((int) $evenement['id_utilisateur'] !== (int) $utilisateurConnecte['id_utilisateur']
    && !a_role($utilisateurConnecte, 'administrateur')) {
    refuser_acces($utilisateurConnecte);
}
if ($evenement['statut_evenement'] === 'annule') {
    afficher_erreur($utilisateurConnecte, 409, 'Événement annulé', 'Un événement annulé ne peut plus être modifié.');
}

$saisie = saisie_evenement($evenement); // valeurs envoyées, ou celles de l'événement
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);

    $pdo->beginTransaction();
    // Verrouille l'événement : personne ne peut s'y inscrire pendant la vérification des places
    $req = $pdo->prepare('SELECT * FROM evenement WHERE id_evenement = :id FOR UPDATE');
    $req->execute([':id' => $idEvenement]);
    $evenement = $req->fetch();

    $erreurs = valider_evenement($pdo, $saisie, $evenement, $donnees);
    if ($erreurs) {
        $pdo->rollBack();
    } else {
        $req = $pdo->prepare(
            'UPDATE evenement
             SET titre = :titre, description = :description, date_debut = :date_debut, date_fin = :date_fin,
                 prix = :prix, nb_places = :nb_places, reserve_majeurs = :reserve_majeurs,
                 id_lieu = :id_lieu, id_categorie = :id_categorie
             WHERE id_evenement = :id'
        );
        $req->execute($donnees + [':id' => $idEvenement]);

        // Des places ont pu être ajoutées : la liste d'attente en profite
        $promus = promouvoir_liste_attente($pdo, $idEvenement);
        $pdo->commit();

        definir_message('success', 'L\'événement a été modifié.'
            . ($promus > 0 ? " $promus personne(s) de la liste d'attente ont obtenu une place." : ''));
        header('Location: mes-evenements.php');
        exit;
    }
}

$titrePage = 'Modifier un événement';
$pageActive = 'mes-evenements.php';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <p class="breadcrumb"><a href="mes-evenements.php">← Retour à mes événements</a></p>
    <h1>Modifier un événement</h1>

    <?php
    $libelleBouton = 'Enregistrer les modifications';
    require __DIR__ . '/../includes/formulaire-evenement.php';
    ?>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
