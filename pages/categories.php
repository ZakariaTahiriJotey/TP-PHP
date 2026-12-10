<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

$message = '';
$typeMessage = 'success';

// Traitement des formulaires (ajouter / renommer / supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $id = (int) ($_POST['categorie_id'] ?? 0);

    try {
        if ($action === 'ajouter' && $nom !== '') {
            $req = $pdo->prepare('INSERT INTO categorie (nom_categorie) VALUES (:nom)');
            $req->execute([':nom' => $nom]);
            $message = 'La catégorie a été ajoutée.';
        } elseif ($action === 'renommer' && $id > 0 && $nom !== '') {
            $req = $pdo->prepare('UPDATE categorie SET nom_categorie = :nom WHERE id_categorie = :id');
            $req->execute([':nom' => $nom, ':id' => $id]);
            $message = 'La catégorie a été renommée.';
        } elseif ($action === 'supprimer' && $id > 0) {
            $req = $pdo->prepare('DELETE FROM categorie WHERE id_categorie = :id');
            $req->execute([':id' => $id]);
            $message = 'La catégorie a été supprimée.';
        }
    } catch (PDOException $ex) {
        $typeMessage = 'error';
        if ($ex->getCode() === '23000' && $action === 'supprimer') {
            // Clé étrangère (ON DELETE RESTRICT) : catégorie utilisée par un événement
            $message = 'Cette catégorie ne peut pas être supprimée : elle est utilisée par au moins un événement.';
        } elseif ($ex->getCode() === '23000') {
            // Contrainte UNIQUE sur nom_categorie
            $message = 'Une catégorie porte déjà ce nom.';
        } else {
            $message = 'Une erreur est survenue, merci de réessayer.';
        }
    }
}

$categories = $pdo->query('SELECT id_categorie, nom_categorie FROM categorie ORDER BY nom_categorie')->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catégories - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-categories">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
          <li><a href="mes-inscriptions.php">Mes inscriptions</a></li>
          <li><a href="historique.php">Historique</a></li>
          <!-- Visible uniquement pour les organisateurs et administrateurs -->
          <li><a href="mes-evenements.php">Mes événements</a></li>
        </ul>
      </nav>
      <!-- Visible uniquement pour les administrateurs -->
      <nav class="nav-admin" aria-label="Administration">
        <ul>
          <li><a href="bilan.php">Bilan</a></li>
          <li><a href="controle.php">Contrôle</a></li>
          <li><a href="lieux.php">Lieux</a></li>
          <li><a href="categories.php" class="active" aria-current="page">Catégories</a></li>
          <li><a href="utilisateurs.php">Utilisateurs</a></li>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?php if ($utilisateurConnecte): ?>
            <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
          <?php endif; ?>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Catégories</h1>

    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= e($typeMessage) ?>" role="alert">
        <?= e($message) ?>
      </div>
    <?php endif; ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">Supprimer</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($categories as $categorie): ?>
          <tr>
            <td>
              <form action="categories.php" method="post" class="form-inline">
                <input type="hidden" name="action" value="renommer">
                <input type="hidden" name="categorie_id" value="<?= e($categorie['id_categorie']) ?>">
                <label for="categorie-<?= e($categorie['id_categorie']) ?>" class="visually-hidden">Nom de la catégorie</label>
                <input type="text" id="categorie-<?= e($categorie['id_categorie']) ?>" name="nom" value="<?= e($categorie['nom_categorie']) ?>" required>
                <button type="submit" class="btn">Renommer</button>
              </form>
            </td>
            <td>
              <form action="categories.php" method="post">
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="categorie_id" value="<?= e($categorie['id_categorie']) ?>">
                <button type="submit" class="btn btn-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($categories)): ?>
          <tr><td colspan="2">Aucune catégorie pour le moment.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <section aria-labelledby="ajout-categorie-titre">
      <h2 id="ajout-categorie-titre">Ajouter une catégorie</h2>
      <form action="categories.php" method="post" class="form">
        <input type="hidden" name="action" value="ajouter">

        <div class="form-group">
          <label for="nouvelle-categorie">Nom</label>
          <input type="text" id="nouvelle-categorie" name="nom" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
      </form>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
