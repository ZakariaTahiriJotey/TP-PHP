<?php
// Démarre la session et charge l'utilisateur connecté depuis la base.
// À inclure après config.php et db.php. Crée la variable $utilisateurConnecte (tableau ou null).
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
function refuser_acces(?array $utilisateurConnecte): void
{
    http_response_code(403);
    $titrePage = 'Accès refusé';
    require __DIR__ . '/header.php';
    require __DIR__ . '/acces-refuse.php';
    require __DIR__ . '/footer.php';
    exit;
}
