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

$evenement = null;            // création : pas d'événement existant
$saisie = saisie_evenement(); // valeurs envoyées, ou champs vides
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $erreurs = valider_evenement($pdo, $saisie, null, $donnees);

    if (!$erreurs) {
        $req = $pdo->prepare(
            'INSERT INTO evenement (id_utilisateur, titre, description, date_debut, date_fin, prix,
                                    nb_places, reserve_majeurs, statut_evenement, id_lieu, id_categorie)
             VALUES (:organisateur, :titre, :description, :date_debut, :date_fin, :prix,
                     :nb_places, :reserve_majeurs, :statut, :id_lieu, :id_categorie)'
        );
        $req->execute($donnees + [
            ':organisateur' => $utilisateurConnecte['id_utilisateur'],
            ':statut' => $saisie['statut'],
        ]);
        definir_message('success', 'L\'événement « ' . $saisie['titre'] . ' » a été créé.');
        header('Location: mes-evenements.php');
        exit;
    }
}

$titrePage = 'Créer un événement';
$pageActive = 'mes-evenements.php';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <p class="breadcrumb"><a href="mes-evenements.php">← Retour à mes événements</a></p>
    <h1>Créer un événement</h1>

    <?php
    $libelleBouton = 'Créer l\'événement';
    require __DIR__ . '/../includes/formulaire-evenement.php';
    ?>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
