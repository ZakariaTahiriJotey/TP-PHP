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
 * Donne les places libres d'un événement aux personnes de sa liste d'attente,
 * dans l'ordre d'inscription. Renvoie le nombre de personnes confirmées.
 * À appeler dans une transaction, après avoir verrouillé l'événement (SELECT ... FOR UPDATE).
 */
function promouvoir_liste_attente(PDO $pdo, int $idEvenement): int
{
    $req = $pdo->prepare(
        "SELECT e.nb_places - (SELECT COUNT(*) FROM inscription i
                               WHERE i.id_evenement = e.id_evenement AND i.statut_inscription = 'confirmee')
         FROM evenement e
         WHERE e.id_evenement = :e"
    );
    $req->execute([':e' => $idEvenement]);
    $placesLibres = (int) $req->fetchColumn();
    if ($placesLibres <= 0) {
        return 0;
    }

    // LIMIT ne peut pas être un paramètre lié ici : la conversion en entier suffit à le sécuriser
    $req = $pdo->prepare(
        "SELECT id_inscription FROM inscription
         WHERE id_evenement = :e AND statut_inscription = 'liste_attente'
         ORDER BY date_inscription, id_inscription
         LIMIT " . $placesLibres
    );
    $req->execute([':e' => $idEvenement]);
    $promus = $req->fetchAll(PDO::FETCH_COLUMN);

    $maj = $pdo->prepare("UPDATE inscription SET statut_inscription = 'confirmee' WHERE id_inscription = :id");
    foreach ($promus as $idInscription) {
        $maj->execute([':id' => $idInscription]);
    }
    return count($promus);
}

$pdo = getPdo();
