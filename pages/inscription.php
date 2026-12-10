<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/validation.php';

// Déjà connecté : pas besoin de créer un compte
if ($utilisateurConnecte) {
    header('Location: agenda.php');
    exit;
}

$erreurs = [];
$succes = false;
$saisie = ['nom' => '', 'prenom' => '', 'email' => '', 'date_naissance' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    foreach ($saisie as $champ => $valeur) {
        $saisie[$champ] = trim($_POST[$champ] ?? '');
    }
    $motDePasse = $_POST['mot_de_passe'] ?? '';
    $confirmation = $_POST['mot_de_passe_confirmation'] ?? '';

    // Nom, prénom (50 caractères max), e-mail libre, date de naissance réelle, mot de passe
    $erreurs = array_merge(
        valider_identite($pdo, $saisie),
        valider_mot_de_passe($motDePasse, $confirmation)
    );

    if (empty($erreurs)) {
        $req = $pdo->prepare(
            'INSERT INTO utilisateur (nom_utilisateur, prenom, email, mot_de_passe, date_naissance)
             VALUES (:nom, :prenom, :email, :mdp, :naissance)'
        );
        try {
            $req->execute([
                ':nom' => $saisie['nom'],
                ':prenom' => $saisie['prenom'],
                ':email' => $saisie['email'],
                ':mdp' => password_hash($motDePasse, PASSWORD_DEFAULT),
                ':naissance' => $saisie['date_naissance'],
            ]);
            $succes = true;
            $saisie = ['nom' => '', 'prenom' => '', 'email' => '', 'date_naissance' => ''];
        } catch (PDOException $ex) {
            // Cas rare : la même adresse a été enregistrée entre la vérification et l'insertion
            error_log('Erreur création de compte : ' . $ex->getMessage());
            $erreurs[] = $ex->getCode() === '23000'
                ? 'Cette adresse e-mail est déjà utilisée.'
                : 'Une erreur est survenue, le compte n\'a pas été créé.';
        }
    }
}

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
      <?= champ_csrf() ?>
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($saisie['nom']) ?>" required>
      </div>

      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" maxlength="50" value="<?= e($saisie['prenom']) ?>" required>
      </div>

      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" maxlength="255" value="<?= e($saisie['email']) ?>" required>
      </div>

      <div class="form-group">
        <label for="date_naissance">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" value="<?= e($saisie['date_naissance']) ?>" required>
      </div>
      <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" autocomplete="new-password" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" minlength="8" autocomplete="new-password" required>
      </div>

      <button type="submit" class="btn btn-primary">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
