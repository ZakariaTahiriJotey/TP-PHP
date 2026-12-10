<?php
/**
 * includes/auth.php – session, connexion, rôles, messages flash.
 *
 * À inclure tout en haut de chaque page (avant tout affichage) :
 *     require_once __DIR__ . '/includes/auth.php';
 *
 * Aucune requête SQL ici : la récupération de l'utilisateur et la
 * vérification du mot de passe se font dans la page de connexion.
 */

// Noms des rôles : à adapter à ceux de la base de données
const ROLE_MEMBRE       = 'membre';
const ROLE_ORGANISATEUR = 'organisateur';
const ROLE_ADMIN        = 'administrateur';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/* -------------------------------------------------------------------------
   État de la session
   ------------------------------------------------------------------------- */

function estConnecte(): bool {
    return !empty($_SESSION['user_id']);
}

function idUtilisateur(): ?int {
    return estConnecte() ? (int) $_SESSION['user_id'] : null;
}

function roleUtilisateur(): ?string {
    return estConnecte() ? ($_SESSION['role'] ?? null) : null;
}

function aRole(string ...$roles): bool {
    return estConnecte() && in_array($_SESSION['role'] ?? null, $roles, true);
}

function estAdmin(): bool {
    return aRole(ROLE_ADMIN);
}

function estOrganisateur(): bool {
    return aRole(ROLE_ORGANISATEUR, ROLE_ADMIN);
}

/* -------------------------------------------------------------------------
   Connexion / déconnexion
   ------------------------------------------------------------------------- */

/**
 * À appeler APRÈS password_verify() réussi.
 * $user : la ligne de la table utilisateur (id, role, prenom, nom...).
 */
function connecterUtilisateur(array $user): void {
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['role']    = $user['role'];
    // Pour l'affichage dans le header (« Hugo · organisateur »)
    $_SESSION['prenom']  = $user['prenom'] ?? '';
}

function deconnecterUtilisateur(): void {
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

/* -------------------------------------------------------------------------
   Protection des pages
   ------------------------------------------------------------------------- */

function exigerConnexion(): void {
    if (!estConnecte()) {
        header('Location: connexion.php');
        exit;
    }
}

function exigerRole(string ...$roles): void {
    exigerConnexion();
    if (!in_array($_SESSION['role'], $roles, true)) {
        http_response_code(403);
        include __DIR__ . '/403.php';
        exit;
    }
}

/**
 * Pour une page qui gère un événement : l'organisateur doit en être
 * propriétaire (sauf admin). À appeler après avoir chargé l'événement.
 *
 * Exemple : exigerProprietaireOuAdmin((int) $evenement['organisateur_id']);
 */
function exigerProprietaireOuAdmin(int $organisateurId): void {
    exigerConnexion();
    if (!estAdmin() && idUtilisateur() !== $organisateurId) {
        http_response_code(403);
        include __DIR__ . '/403.php';
        exit;
    }
}

/* -------------------------------------------------------------------------
   Messages flash (POST / Redirect / GET)
   ------------------------------------------------------------------------- */

function definirFlash(string $message): void {
    $_SESSION['flash'] = $message;
}

/** Lit puis supprime le message : il ne s'affiche qu'une fois. */
function lireFlash(): ?string {
    $message = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $message;
}
