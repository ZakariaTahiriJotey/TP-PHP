<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

$roles = ['membre' => 'Membre', 'organisateur' => 'Organisateur', 'administrateur' => 'Administrateur'];
$message = '';
$typeMessage = 'success';

// Changement de rôle d'un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['utilisateur_id'] ?? 0);
    $role = $_POST['role'] ?? '';
    if ($id > 0 && isset($roles[$role])) {
        $req = $pdo->prepare('UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id');
        $req->execute([':role' => $role, ':id' => $id]);
        $message = 'Le rôle a été mis à jour.';
    } else {
        $typeMessage = 'error';
        $message = 'Rôle invalide.';
    }
}

$utilisateurs = $pdo->query(
    'SELECT id_utilisateur, prenom, nom_utilisateur, email, role
     FROM utilisateur
     ORDER BY nom_utilisateur, prenom'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Utilisateurs - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-utilisateurs">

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
          <li><a href="categories.php">Catégories</a></li>
          <li><a href="utilisateurs.php" class="active" aria-current="page">Utilisateurs</a></li>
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

    <h1>Utilisateurs</h1>

    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= e($typeMessage) ?>" role="alert">
        <?= e($message) ?>
      </div>
    <?php endif; ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Rôle</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($utilisateurs as $u):
            $nomComplet = $u['prenom'] . ' ' . $u['nom_utilisateur'];
            $id = $u['id_utilisateur']; ?>
          <tr>
            <td><?= e($nomComplet) ?></td>
            <td><?= e($u['email']) ?></td>
            <td>
              <form action="utilisateurs.php" method="post" class="form-inline">
                <input type="hidden" name="utilisateur_id" value="<?= e($id) ?>">
                <label for="role-<?= e($id) ?>" class="visually-hidden">Rôle de <?= e($nomComplet) ?></label>
                <select id="role-<?= e($id) ?>" name="role">
                  <?php foreach ($roles as $valeur => $libelle): ?>
                    <option value="<?= e($valeur) ?>"<?= $u['role'] === $valeur ? ' selected' : '' ?>><?= e($libelle) ?></option>
                  <?php endforeach; ?>
                </select>
                <button type="submit" class="btn">Enregistrer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
