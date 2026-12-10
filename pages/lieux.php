<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Page réservée aux administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'administrateur');

$message = '';
$typeMessage = 'success';

// Traitement des formulaires (ajout, modification, suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $action = $_POST['action'] ?? 'enregistrer';
    $id = (int) ($_POST['lieu_id'] ?? 0);

    try {
        if ($action === 'supprimer' && $id > 0) {
            $req = $pdo->prepare('DELETE FROM lieu WHERE id_lieu = :id');
            $req->execute([':id' => $id]);
            $message = 'Le lieu a été supprimé.';
        } else {
            $donnees = [
                ':nom' => trim($_POST['nom'] ?? ''),
                ':adresse' => trim($_POST['adresse'] ?? ''),
                ':ville' => trim($_POST['ville'] ?? ''),
                ':capacite' => (int) ($_POST['capacite_max'] ?? 0),
            ];
            // Plus grand nombre de places d'un événement à venir dans ce lieu : la capacité ne peut pas descendre en dessous
            $placesMax = 0;
            if ($id > 0) {
                $req = $pdo->prepare("SELECT COALESCE(MAX(nb_places), 0) FROM evenement
                                      WHERE id_lieu = :id AND statut_evenement <> 'annule' AND date_fin > NOW()");
                $req->execute([':id' => $id]);
                $placesMax = (int) $req->fetchColumn();
            }

            if ($donnees[':nom'] === '' || $donnees[':adresse'] === '' || $donnees[':ville'] === '' || $donnees[':capacite'] < 1) {
                $typeMessage = 'error';
                $message = 'Tous les champs sont obligatoires et la capacité doit être supérieure à 0.';
            } elseif (mb_strlen($donnees[':nom']) > 100 || mb_strlen($donnees[':adresse']) > 255 || mb_strlen($donnees[':ville']) > 100) {
                $typeMessage = 'error';
                $message = 'Le nom et la ville sont limités à 100 caractères, l\'adresse à 255.';
            } elseif ($donnees[':capacite'] < $placesMax) {
                $typeMessage = 'error';
                $message = "La capacité ne peut pas être inférieure à $placesMax : un événement à venir dans ce lieu propose autant de places.";
            } elseif ($id > 0) {
                $donnees[':id'] = $id;
                $req = $pdo->prepare('UPDATE lieu SET nom_lieu = :nom, adresse = :adresse, ville = :ville, capacite_max = :capacite WHERE id_lieu = :id');
                $req->execute($donnees);
                $message = 'Le lieu a été modifié.';
            } else {
                $req = $pdo->prepare('INSERT INTO lieu (nom_lieu, adresse, ville, capacite_max) VALUES (:nom, :adresse, :ville, :capacite)');
                $req->execute($donnees);
                $message = 'Le lieu a été ajouté.';
            }
        }
    } catch (PDOException $ex) {
        $typeMessage = 'error';
        // 23000 : contrainte non respectée (en pratique, suppression d'un lieu encore utilisé)
        $message = $ex->getCode() === '23000' && $action === 'supprimer'
            ? 'Ce lieu ne peut pas être supprimé : il est utilisé par au moins un événement.'
            : 'Une erreur est survenue, merci de réessayer.';
    }
}

$lieux = $pdo->query('SELECT id_lieu, nom_lieu, adresse, ville, capacite_max FROM lieu ORDER BY nom_lieu')->fetchAll();

// Lieu en cours de modification (lieux.php?modifier=ID)
$lieuModifie = null;
if (isset($_GET['modifier'])) {
    $req = $pdo->prepare('SELECT id_lieu, nom_lieu, adresse, ville, capacite_max FROM lieu WHERE id_lieu = :id');
    $req->execute([':id' => (int) $_GET['modifier']]);
    $lieuModifie = $req->fetch() ?: null;
}

$titrePage = 'Lieux';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Lieux</h1>

    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= e($typeMessage) ?>" role="alert">
        <?= e($message) ?>
      </div>
    <?php endif; ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">Adresse</th>
          <th scope="col">Ville</th>
          <th scope="col">Capacité</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lieux as $lieu): ?>
          <tr>
            <td><?= e($lieu['nom_lieu']) ?></td>
            <td><?= e($lieu['adresse']) ?></td>
            <td><?= e($lieu['ville']) ?></td>
            <td><?= e($lieu['capacite_max']) ?></td>
            <td class="actions">
              <a href="lieux.php?modifier=<?= e($lieu['id_lieu']) ?>">Modifier</a>
              <form action="lieux.php" method="post">
                <?= champ_csrf() ?>
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="lieu_id" value="<?= e($lieu['id_lieu']) ?>">
                <button type="submit" class="btn btn-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($lieux)): ?>
          <tr><td colspan="5">Aucun lieu pour le moment.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <section aria-labelledby="form-lieu-titre">
      <h2 id="form-lieu-titre"><?= $lieuModifie ? 'Modifier le lieu' : 'Ajouter un lieu' ?></h2>
      <form action="lieux.php" method="post" class="form">
        <?= champ_csrf() ?>
        <?php if ($lieuModifie): ?>
          <input type="hidden" name="lieu_id" value="<?= e($lieuModifie['id_lieu']) ?>">
        <?php endif; ?>

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" value="<?= e($lieuModifie['nom_lieu'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="adresse">Adresse</label>
          <input type="text" id="adresse" name="adresse" value="<?= e($lieuModifie['adresse'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="ville">Ville</label>
          <input type="text" id="ville" name="ville" value="<?= e($lieuModifie['ville'] ?? '') ?>" required>
        </div>

        <div class="form-group">
          <label for="capacite_max">Capacité maximale</label>
          <input type="number" id="capacite_max" name="capacite_max" min="1" value="<?= e($lieuModifie['capacite_max'] ?? '') ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><?= $lieuModifie ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($lieuModifie): ?>
          <a href="lieux.php" class="btn">Annuler</a>
        <?php endif; ?>
      </form>
    </section>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
