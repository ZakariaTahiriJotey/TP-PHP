<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Page réservée aux administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'administrateur');

$roles = ['membre' => 'Membre', 'organisateur' => 'Organisateur', 'administrateur' => 'Administrateur'];
$message = '';
$typeMessage = 'success';

// Changement de rôle d'un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) ($_POST['utilisateur_id'] ?? 0);
    $role = $_POST['role'] ?? '';
    if ($id === (int) $utilisateurConnecte['id_utilisateur']) {
        // Évite qu'un administrateur se retire ses propres droits par erreur
        $typeMessage = 'error';
        $message = 'Vous ne pouvez pas modifier votre propre rôle.';
    } elseif ($id > 0 && isset($roles[$role])) {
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
<?php
$titrePage = 'Utilisateurs';
require_once __DIR__ . '/../includes/header.php';
?>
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
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
