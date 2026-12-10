<?php
// Connexion à la base. Crée la variable $pdo (utilisée par les pages de pages/)
// et fournit getPdo() pour les scripts qui préfèrent appeler une fonction.
require_once __DIR__ . '/config.php';

/**
 * Retourne la connexion PDO à la base (créée une seule fois, puis réutilisée).
 */
function getPdo(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOTE . ';port=' . DB_PORT . ';dbname=' . DB_NOM . ';charset=utf8mb4',
                DB_UTILISATEUR,
                DB_MOT_DE_PASSE,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            echo '<p>Le site est momentanément indisponible. Merci de réessayer plus tard.</p>';
            // En développement seulement : echo $e->getMessage();
            exit;
        }
    }

    return $pdo;
}

/**
 * Indique si une erreur PDO vient d'un doublon sur une contrainte UNIQUE
 * (code MySQL 1062, par exemple un email déjà présent dans la table utilisateur).
 */
function estErreurDoublon(PDOException $e): bool
{
    return $e->getCode() === '23000' && (int) ($e->errorInfo[1] ?? 0) === 1062;
}

$pdo = getPdo();
