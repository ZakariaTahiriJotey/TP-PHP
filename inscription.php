<?php
declare(strict_types=1);


require_once __DIR__ . '/includes/helpers.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/validation.php';

demarrerSession();

// Un utilisateur déjà connecté n'a rien à faire ici.
if (!empty($_SESSION['user_id'])) {
    rediriger('index.php');
}

$pdo = getPdo();

// Valeurs affichées dans les champs (vides au premier affichage).
$valeurs = ['nom' => '', 'prenom' => '', 'email' => '', 'date_naissance' => ''];
$erreurs = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Récupération des champs texte : trim() retire les espaces autour,
    // "?? ''" évite une erreur si le champ est absent de la requête.
    foreach ($valeurs as $champ => $_) {
        $valeurs[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }
    // Les mots de passe ne sont jamais nettoyés ni réaffichés.
    $motDePasse   = (string) ($_POST['mot_de_passe'] ?? '');
    $confirmation = (string) ($_POST['confirmation'] ?? '');

    if (!verifierCsrf($_POST['csrf'] ?? null)) {
        // Jeton absent ou faux : requête suspecte, on refuse.
        $erreurs['general'] = 'Formulaire expiré ou invalide. Veuillez réessayer.';
    } else {
        $erreurs = validerInscription($pdo, $valeurs, $motDePasse, $confirmation);

        if ($erreurs === []) {
            try {
                // Hachage du mot de passe : jamais de mot de passe en clair en base.
                $hash = password_hash($motDePasse, PASSWORD_DEFAULT);

                creerUtilisateur($pdo, $valeurs, $hash);

                // Succès : message flash puis redirection vers la connexion.
                ajouterFlash('succes', 'Votre compte a bien été créé. Vous pouvez vous connecter.');
                rediriger('connexion.php');

            } catch (PDOException $e) {
                if (estErreurDoublon($e)) {
                    // Cas rare : email créé entre la validation et l'insertion.
                    $erreurs['email'] = 'Cet email est déjà utilisé.';
                } else {
                    // Autre erreur SQL : détail dans le journal, message neutre à l'écran.
                    error_log('Erreur inscription : ' . $e->getMessage());
                    $erreurs['general'] = "Une erreur est survenue, l'inscription a échoué.";
                }
            }
        }
    }
}

$titre = "S'inscrire";
require __DIR__ . '/includes/header.php';
?>

<h1>S'inscrire</h1>

<?php if (isset($erreurs['general'])): ?>
    <p class="flash flash-erreur"><?= e($erreurs['general']) ?></p>
<?php endif; ?>

<!-- novalidate : on laisse le serveur faire la validation (messages homogènes) -->
<form action="inscription.php" method="post" novalidate>

    <!-- Jeton CSRF : prouve que le formulaire vient bien de notre site -->
    <input type="hidden" name="csrf" value="<?= e(jetonCsrf()) ?>">

    <p>
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" maxlength="50" required
               value="<?= e($valeurs['nom']) ?>">
        <?php if (isset($erreurs['nom'])): ?>
            <span class="erreur"><?= e($erreurs['nom']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="prenom">Prénom :</label>
        <input type="text" id="prenom" name="prenom" maxlength="50" required
               value="<?= e($valeurs['prenom']) ?>">
        <?php if (isset($erreurs['prenom'])): ?>
            <span class="erreur"><?= e($erreurs['prenom']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="email">Email :</label>
        <input type="email" id="email" name="email" maxlength="255" required
               value="<?= e($valeurs['email']) ?>">
        <?php if (isset($erreurs['email'])): ?>
            <span class="erreur"><?= e($erreurs['email']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="date_naissance">Date de naissance :</label>
        <!-- max = hier : le navigateur empêche de choisir une date future -->
        <input type="date" id="date_naissance" name="date_naissance" required
               max="<?= e(date('Y-m-d', strtotime('-1 day'))) ?>"
               value="<?= e($valeurs['date_naissance']) ?>">
        <?php if (isset($erreurs['date_naissance'])): ?>
            <span class="erreur"><?= e($erreurs['date_naissance']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="mot_de_passe">Mot de passe (8 caractères minimum) :</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" minlength="8" required
               autocomplete="new-password">
        <?php if (isset($erreurs['mot_de_passe'])): ?>
            <span class="erreur"><?= e($erreurs['mot_de_passe']) ?></span>
        <?php endif; ?>
    </p>

    <p>
        <label for="confirmation">Confirmer le mot de passe :</label>
        <input type="password" id="confirmation" name="confirmation" minlength="8" required
               autocomplete="new-password">
        <?php if (isset($erreurs['confirmation'])): ?>
            <span class="erreur"><?= e($erreurs['confirmation']) ?></span>
        <?php endif; ?>
    </p>

    <p><button type="submit">S'inscrire</button></p>
</form>

<p><a href="connexion.php">Déjà un compte ? Connectez-vous ici.</a></p>

<?php require __DIR__ . '/includes/footer.php'; ?>
