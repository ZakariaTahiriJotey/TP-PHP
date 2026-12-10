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

// Indique si l'utilisateur organise au moins un événement.
function organise_des_evenements(PDO $pdo, int $idUtilisateur): bool
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM evenement WHERE id_utilisateur = :id');
    $req->execute([':id' => $idUtilisateur]);
    return $req->fetchColumn() > 0;
}

// Changement de rôle d'un utilisateur
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $id = (int) ($_POST['utilisateur_id'] ?? 0);
    $role = $_POST['role'] ?? '';
    // Utilisateur qui n'existe pas : page 404
    $req = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE id_utilisateur = :id');
    $req->execute([':id' => $id]);
    if (!$req->fetchColumn()) {
        afficher_erreur($utilisateurConnecte, 404, 'Utilisateur introuvable', "Cet utilisateur n'existe pas.");
    }

    if ($id === (int) $utilisateurConnecte['id_utilisateur']) {
        // Évite qu'un administrateur se retire ses propres droits par erreur
        $typeMessage = 'error';
        $message = 'Vous ne pouvez pas modifier votre propre rôle.';
    } elseif ($role === 'membre' && organise_des_evenements($pdo, $id)) {
        // Un simple membre ne peut pas gérer d'événements : il les perdrait de vue
        $typeMessage = 'error';
        $message = 'Cet utilisateur organise des événements : il doit rester organisateur ou administrateur.';
    } elseif (isset($roles[$role])) {
        $req = $pdo->prepare('UPDATE utilisateur SET role = :role WHERE id_utilisateur = :id');
        $req->execute([':role' => $role, ':id' => $id]);
        // Succès : POST/Redirect/GET, le message s'affiche après la redirection
        definir_message('success', 'Le rôle a été mis à jour.');
        header('Location: utilisateurs.php');
        exit;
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
                <?= champ_csrf() ?>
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
