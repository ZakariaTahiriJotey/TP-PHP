<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Déjà connecté : pas besoin de créer un compte
if ($utilisateurConnecte) {
    header('Location: agenda.php');
    exit;
}

$erreurs = [];
$succes = false;
$saisie = ['nom' => '', 'prenom' => '', 'email' => '', 'date_naissance' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($saisie as $champ => $valeur) {
        $saisie[$champ] = trim($_POST[$champ] ?? '');
    }
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['mot_de_passe_confirmation'] ?? '';

    if ($saisie['nom'] === '' || $saisie['prenom'] === '') {
        $erreurs[] = 'Le nom et le prénom sont obligatoires.';
    }
    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL)) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    }
    $date = DateTime::createFromFormat('Y-m-d', $saisie['date_naissance']);
    if (!$date || $date > new DateTime()) {
        $erreurs[] = "La date de naissance n'est pas valide.";
    }
    if (strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }

    // Adresse e-mail déjà utilisée ?
    if (empty($erreurs)) {
        $req = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email');
        $req->execute([':email' => $saisie['email']]);
        if ($req->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    if (empty($erreurs)) {
        $req = $pdo->prepare(
            'INSERT INTO utilisateur (nom_utilisateur, prenom, email, mot_de_passe, date_naissance)
             VALUES (:nom, :prenom, :email, :mdp, :naissance)'
        );
        $req->execute([
            ':nom' => $saisie['nom'],
            ':prenom' => $saisie['prenom'],
            ':email' => $saisie['email'],
            ':mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
            ':naissance' => $saisie['date_naissance'],
        ]);
        $succes = true;
        $saisie = ['nom' => '', 'prenom' => '', 'email' => '', 'date_naissance' => ''];
    }
}
?>
<?php
$titrePage = 'Créer un compte';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Créer un compte</h1>

    <?php if ($succes): ?>
      <div class="alert alert-success" role="alert">
        Votre compte a bien été créé. Vous pouvez maintenant <a href="connexion.php">vous connecter</a>.
      </div>
    <?php endif; ?>

    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-error" role="alert">
        <ul>
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="inscription.php" method="post" class="form">
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" value="<?= e($saisie['nom']) ?>" required>
      </div>

      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" value="<?= e($saisie['prenom']) ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" value="<?= e($saisie['email']) ?>" required>
      </div>

      <div class="form-group">
        <label for="date_naissance">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" value="<?= e($saisie['date_naissance']) ?>" required>
      </div>
      <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
      </div>

      <button type="submit" class="btn btn-primary">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
