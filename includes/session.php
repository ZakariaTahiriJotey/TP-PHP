<?php
// Session, utilisateur connecté, droits d'accès, messages « flash » et protection CSRF.
// À inclure après config.php, db.php et fonctions.php.
// Crée la variable $utilisateurConnecte (tableau ou null pour un visiteur).
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$utilisateurConnecte = null;
if (!empty($_SESSION['id_utilisateur'])) {
    $req = $pdo->prepare('SELECT id_utilisateur, nom_utilisateur, prenom, email, date_naissance, role FROM utilisateur WHERE id_utilisateur = :id');
    $req->execute([':id' => $_SESSION['id_utilisateur']]);
    $utilisateurConnecte = $req->fetch() ?: null;
    if (!$utilisateurConnecte) {
        // Compte supprimé entre-temps : on ferme la session
        unset($_SESSION['id_utilisateur']);
    }
}

/* ---------------------------------------------------------------------------
   Droits d'accès
   --------------------------------------------------------------------------- */

// Redirige vers la page de connexion si personne n'est connecté,
// sinon renvoie l'utilisateur (jamais null).
// À utiliser ainsi : $utilisateurConnecte = exiger_connexion($utilisateurConnecte);
// L'affectation indique à l'éditeur que la variable contient bien un tableau ensuite.
function exiger_connexion(?array $utilisateur): array
{
    if (!$utilisateur) {
        header('Location: connexion.php');
        exit;
    }
    return $utilisateur;
}

// Indique si l'utilisateur (ou null pour un visiteur) a l'un des rôles donnés.
function a_role(?array $utilisateur, string ...$roles): bool
{
    return $utilisateur !== null && in_array($utilisateur['role'], $roles, true);
}

// Comme exiger_connexion(), mais exige en plus l'un des rôles donnés.
// Sinon : page « Accès refusé » (code HTTP 403) et arrêt du script.
// À utiliser ainsi : $utilisateurConnecte = exiger_role($utilisateurConnecte, 'administrateur');
function exiger_role(?array $utilisateur, string ...$roles): array
{
    $utilisateur = exiger_connexion($utilisateur);
    if (!a_role($utilisateur, ...$roles)) {
        refuser_acces($utilisateur);
    }
    return $utilisateur;
}

// Affiche la page « Accès refusé » (code HTTP 403) et arrête le script.
function refuser_acces(?array $utilisateur): void
{
    afficher_erreur($utilisateur, 403, 'Accès refusé', "Vous n'avez pas les droits nécessaires pour accéder à cette page.");
}

// Affiche une page d'erreur complète (header, message, footer) puis arrête le script.
function afficher_erreur(?array $utilisateurConnecte, int $codeHttp, string $titrePage, string $messageErreur): void
{
    http_response_code($codeHttp);
    require __DIR__ . '/header.php';
    require __DIR__ . '/page-erreur.php';
    require __DIR__ . '/footer.php';
    exit;
}

/* ---------------------------------------------------------------------------
   Messages « flash » : affichés une seule fois, sur la page suivante
   (après une redirection). L'affichage se fait dans header.php.
   --------------------------------------------------------------------------- */

// $type : « success » ou « error » (classes CSS alert-success / alert-error)
function definir_message(string $type, string $texte): void
{
    $_SESSION['message'] = ['type' => $type, 'texte' => $texte];
}

// Renvoie le message en attente (ou null) et le supprime de la session.
function lire_message(): ?array
{
    $message = $_SESSION['message'] ?? null;
    unset($_SESSION['message']);
    return $message;
}

/* ---------------------------------------------------------------------------
   Protection CSRF : chaque formulaire POST contient un jeton secret propre
   à la session. Un site extérieur ne le connaît pas et ne peut donc pas
   faire envoyer un formulaire à la place de l'utilisateur.
   --------------------------------------------------------------------------- */

// Jeton de la session (créé au premier appel).
function jeton_csrf(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

// Champ caché à placer dans chaque formulaire POST.
function champ_csrf(): string
{
    return '<input type="hidden" name="csrf" value="' . e(jeton_csrf()) . '">';
}

// À appeler au début de chaque traitement POST : arrête tout si le jeton est absent ou faux.
function exiger_csrf(?array $utilisateur): void
{
    $jeton = $_POST['csrf'] ?? '';
    if (!is_string($jeton) || empty($_SESSION['csrf']) || !hash_equals($_SESSION['csrf'], $jeton)) {
        afficher_erreur($utilisateur, 400, 'Formulaire expiré', "Le formulaire a expiré ou n'est pas valide. Revenez à la page précédente, rechargez-la puis réessayez.");
    }
}

/* ---------------------------------------------------------------------------
   Déconnexion
   --------------------------------------------------------------------------- */

// Vide la session, supprime son cookie dans le navigateur puis détruit la session.
function fermer_session(): void
{
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 3600, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}
