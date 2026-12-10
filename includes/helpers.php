<?php
declare(strict_types=1);

function e(?string $valeur): string
{
    // ENT_QUOTES : échappe aussi les apostrophes et les guillemets,
    // indispensable quand on met une valeur dans un attribut value="...".
    return htmlspecialchars($valeur ?? '', ENT_QUOTES, 'UTF-8');
}

/**
 * Démarre la session une seule fois, même si la fonction est
 * appelée plusieurs fois (header.php, pages...).
 */
function demarrerSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

/**
 * Redirige vers une autre page puis arrête le script.
 * Le exit est obligatoire : sans lui, PHP continuerait à s'exécuter.
 */
function rediriger(string $url): void
{
    header('Location: ' . $url);
    exit;
}

/**
 * Ajoute un message flash : il sera affiché UNE fois à la prochaine
 * page chargée (pattern POST / Redirect / GET).
 *
 * @param string $type    "succes" ou "erreur" (sert pour la classe CSS)
 * @param string $message texte à afficher
 */
function ajouterFlash(string $type, string $message): void
{
    $_SESSION['flash'][] = ['type' => $type, 'message' => $message];
}

/**
 * Récupère les messages flash ET les supprime de la session,
 * pour qu'ils ne s'affichent qu'une seule fois.
 *
 * @return array<int, array{type: string, message: string}>
 */
function recupererFlashs(): array
{
    $flashs = $_SESSION['flash'] ?? [];
    unset($_SESSION['flash']);
    return $flashs;
}

/**
 * Retourne le jeton CSRF de la session (il est créé au premier appel).
 * Il faut le mettre dans un champ caché de chaque formulaire POST.
 */
function jetonCsrf(): string
{
    if (empty($_SESSION['csrf'])) {
        // random_bytes : générateur cryptographiquement sûr.
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Vérifie le jeton CSRF reçu avec le jeton de la session.
 * hash_equals compare en temps constant (évite les attaques par timing).
 */
function verifierCsrf(?string $jeton): bool
{
    return is_string($jeton)
        && isset($_SESSION['csrf'])
        && hash_equals($_SESSION['csrf'], $jeton);
}
