<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Déjà connecté : pas besoin de se reconnecter
if ($utilisateurConnecte) {
    header('Location: agenda.php');
    exit;
}

$erreur = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $email = trim($_POST['email'] ?? '');
    $req = $pdo->prepare('SELECT id_utilisateur, prenom, mot_de_passe FROM utilisateur WHERE email = :email');
    $req->execute([':email' => $email]);
    $utilisateur = $req->fetch();

    if ($utilisateur && password_verify($_POST['mot_de_passe'] ?? '', $utilisateur['mot_de_passe'])) {
        session_regenerate_id(true);
        $_SESSION['id_utilisateur'] = (int) $utilisateur['id_utilisateur'];
        definir_message('success', 'Bonjour ' . $utilisateur['prenom'] . ', vous êtes connecté.');
        header('Location: agenda.php');
        exit;
    }
    $erreur = 'Adresse e-mail ou mot de passe incorrect.';
}

$titrePage = 'Connexion';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Connexion</h1>

    <?php if ($erreur !== ''): ?>
      <div class="alert alert-error" role="alert">
        <?= e($erreur) ?>
      </div>
    <?php endif; ?>

    <form action="connexion.php" method="post" class="form">
      <?= champ_csrf() ?>
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($email) ?>" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
      </div>

      <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
