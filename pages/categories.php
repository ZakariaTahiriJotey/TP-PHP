<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Page réservée aux administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'administrateur');

$message = '';
$typeMessage = 'success';

// Traitement des formulaires (ajouter / renommer / supprimer)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $action = $_POST['action'] ?? '';
    $nom = trim($_POST['nom'] ?? '');
    $id = (int) ($_POST['categorie_id'] ?? 0);

    try {
        if (in_array($action, ['ajouter', 'renommer'], true) && ($nom === '' || mb_strlen($nom) > 50)) {
            $typeMessage = 'error';
            $message = 'Le nom de la catégorie est obligatoire et limité à 50 caractères.';
        } elseif ($action === 'ajouter') {
            $req = $pdo->prepare('INSERT INTO categorie (nom_categorie) VALUES (:nom)');
            $req->execute([':nom' => $nom]);
            $message = 'La catégorie a été ajoutée.';
        } elseif ($action === 'renommer' && $id > 0) {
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

$titrePage = 'Catégories';
require_once __DIR__ . '/../includes/header.php';
?>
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
                <?= champ_csrf() ?>
                <input type="hidden" name="action" value="renommer">
                <input type="hidden" name="categorie_id" value="<?= e($categorie['id_categorie']) ?>">
                <label for="categorie-<?= e($categorie['id_categorie']) ?>" class="visually-hidden">Nom de la catégorie</label>
                <input type="text" id="categorie-<?= e($categorie['id_categorie']) ?>" name="nom" value="<?= e($categorie['nom_categorie']) ?>" required>
                <button type="submit" class="btn">Renommer</button>
              </form>
            </td>
            <td>
              <form action="categories.php" method="post">
                <?= champ_csrf() ?>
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
        <?= champ_csrf() ?>
        <input type="hidden" name="action" value="ajouter">

        <div class="form-group">
          <label for="nouvelle-categorie">Nom</label>
          <input type="text" id="nouvelle-categorie" name="nom" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
      </form>
    </section>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
