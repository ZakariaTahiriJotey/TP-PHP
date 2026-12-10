<?php
declare(strict_types=1);

require_once __DIR__ . '/utilisateurs.php';


/**
 * Valide le formulaire d'inscription.
 *
 * @param array<string, string> $valeurs nom, prenom, email, date_naissance (déjà trim)
 * @return array<string, string> erreurs indexées par nom de champ (vide si tout est OK)
 */
function validerInscription(PDO $pdo, array $valeurs, string $motDePasse, string $confirmation): array
{
    $erreurs = [];

    //  Nom et prénom : obligatoires, 50 caractères maximum 
    $libelles = ['nom' => 'Le nom', 'prenom' => 'Le prénom'];
    foreach ($libelles as $champ => $libelle) {
        if ($valeurs[$champ] === '') {
            $erreurs[$champ] = "$libelle est obligatoire.";
        } elseif (mb_strlen($valeurs[$champ]) > 50) {
            // mb_strlen compte les caractères (et pas les octets) : les accents comptent pour 1.
            $erreurs[$champ] = "$libelle ne doit pas dépasser 50 caractères.";
        }
    }

    //  Email : format valide, longueur, unicité 
    $email = $valeurs['email'];
    if ($email === '') {
        $erreurs['email'] = "L'email est obligatoire.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 255) {
        $erreurs['email'] = "Le format de l'email n'est pas valide.";
    } elseif (emailExiste($pdo, $email)) {
        $erreurs['email'] = 'Cet email est déjà utilisé.';
    }

    //  Date de naissance : date réelle et passée 
    // Le "!" au début du format met l'heure à 00:00:00 (sinon c'est l'heure actuelle).
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', $valeurs['date_naissance']);
    $anomalies = DateTimeImmutable::getLastErrors();

    // createFromFormat accepte "2026-02-31" en le décalant au 3 mars :
    // on regarde donc les avertissements pour rejeter les dates impossibles.
    

    $dateValide = $date !== false
        && ($anomalies === false
            || ($anomalies['warning_count'] === 0 && $anomalies['error_count'] === 0));

    if ($valeurs['date_naissance'] === '') {
        $erreurs['date_naissance'] = 'La date de naissance est obligatoire.';
    } elseif (!$dateValide) {
        $erreurs['date_naissance'] = "La date de naissance n'est pas une date valide.";
    } elseif ($date >= new DateTimeImmutable('today')) {
        // Comparaison faite en PHP, comme partout dans le site (choix du sujet).
        $erreurs['date_naissance'] = 'La date de naissance doit être dans le passé.';
    } elseif ($date < new DateTimeImmutable('1900-01-01')) {
        $erreurs['date_naissance'] = "La date de naissance n'est pas réaliste.";
    }

    // Mot de passe : 8 caractères minimum, deux saisies identiques 
    // On ne fait PAS de trim() sur un mot de passe : les espaces comptent.
    if (mb_strlen($motDePasse) < 8) {
        $erreurs['mot_de_passe'] = 'Le mot de passe doit faire au moins 8 caractères.';
    } elseif ($motDePasse !== $confirmation) {
        $erreurs['confirmation'] = 'Les deux mots de passe ne sont pas identiques.';
    }

    return $erreurs;
}
