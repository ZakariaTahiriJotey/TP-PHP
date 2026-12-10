<?php
declare(strict_types=1);

// Requêtes sur la table utilisateur.

/**
 * Indique si un utilisateur possède déjà cette adresse email.
 */
function emailExiste(PDO $pdo, string $email): bool
{
    $req = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email');
    $req->execute([':email' => $email]);
    return (int) $req->fetchColumn() > 0;
}

/**
 * Crée un utilisateur (rôle « membre » par défaut, défini par la base)
 * et retourne son identifiant.
 *
 * @param array<string, string> $valeurs nom, prenom, email, date_naissance (déjà validés)
 * @param string $hash mot de passe déjà haché avec password_hash()
 */
function creerUtilisateur(PDO $pdo, array $valeurs, string $hash): int
{
    $req = $pdo->prepare(
        'INSERT INTO utilisateur (nom_utilisateur, prenom, email, mot_de_passe, date_naissance)
         VALUES (:nom, :prenom, :email, :mot_de_passe, :date_naissance)'
    );
    $req->execute([
        ':nom' => $valeurs['nom'],
        ':prenom' => $valeurs['prenom'],
        ':email' => $valeurs['email'],
        ':mot_de_passe' => $hash,
        ':date_naissance' => $valeurs['date_naissance'],
    ]);

    return (int) $pdo->lastInsertId();
}
