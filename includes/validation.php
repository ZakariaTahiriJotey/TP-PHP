<?php
// Fonctions de validation des formulaires (comptes utilisateurs et événements).
// Chaque fonction de validation renvoie un tableau d'erreurs (vide si tout est correct).

/* ---------------------------------------------------------------------------
   Dates
   Toutes les comparaisons avec la date du jour se font en SQL (NOW(), CURDATE()),
   comme dans les requêtes des pages : une seule horloge, celle de MySQL.
   Un événement « a commencé » si date_debut <= NOW() ; une personne est mineure
   à un événement si TIMESTAMPDIFF(YEAR, date_naissance, date_debut) < 18.
   --------------------------------------------------------------------------- */

// Indique si la date (et l'heure) est dans le futur.
function date_future(PDO $pdo, DateTimeImmutable $date): bool
{
    $req = $pdo->prepare('SELECT :d > NOW()');
    $req->execute([':d' => $date->format('Y-m-d H:i:s')]);
    return (bool) $req->fetchColumn();
}

// Indique si le jour est passé (avant aujourd'hui).
function date_passee(PDO $pdo, DateTimeImmutable $date): bool
{
    $req = $pdo->prepare('SELECT :d < CURDATE()');
    $req->execute([':d' => $date->format('Y-m-d')]);
    return (bool) $req->fetchColumn();
}

// Convertit une date saisie (format $format) en objet date, ou null si elle est invalide.
// Le contrôle « format inverse » rejette les dates impossibles comme 2005-02-31,
// que PHP transformerait sinon silencieusement en 3 mars.
function date_saisie(string $valeur, string $format = 'Y-m-d'): ?DateTimeImmutable
{
    $date = DateTimeImmutable::createFromFormat('!' . $format, $valeur);
    return ($date && $date->format($format) === $valeur) ? $date : null;
}

/* ---------------------------------------------------------------------------
   Comptes utilisateurs
   --------------------------------------------------------------------------- */

// Nom, prénom, e-mail et date de naissance.
// $idExclu : utilisateur à ignorer pour le contrôle d'e-mail déjà utilisé (modification de son propre compte).
function valider_identite(PDO $pdo, array $saisie, ?int $idExclu = null): array
{
    $erreurs = [];

    foreach (['nom' => 'Le nom', 'prenom' => 'Le prénom'] as $champ => $libelle) {
        if ($saisie[$champ] === '') {
            $erreurs[] = "$libelle est obligatoire.";
        } elseif (mb_strlen($saisie[$champ]) > 50) {
            $erreurs[] = "$libelle ne doit pas dépasser 50 caractères.";
        }
    }

    if (!filter_var($saisie['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($saisie['email']) > 255) {
        $erreurs[] = "L'adresse e-mail n'est pas valide.";
    } else {
        $req = $pdo->prepare('SELECT COUNT(*) FROM utilisateur WHERE email = :email AND id_utilisateur <> :id');
        $req->execute([':email' => $saisie['email'], ':id' => $idExclu ?? 0]);
        if ($req->fetchColumn() > 0) {
            $erreurs[] = 'Cette adresse e-mail est déjà utilisée.';
        }
    }

    $naissance = date_saisie($saisie['date_naissance']);
    if (!$naissance || !date_passee($pdo, $naissance) || $naissance < new DateTimeImmutable('1900-01-01')) {
        $erreurs[] = "La date de naissance n'est pas valide.";
    }

    return $erreurs;
}

// Nouveau mot de passe : 8 caractères minimum, deux saisies identiques.
function valider_mot_de_passe(string $motDePasse, string $confirmation): array
{
    $erreurs = [];
    if (mb_strlen($motDePasse) < 8) {
        $erreurs[] = 'Le mot de passe doit contenir au moins 8 caractères.';
    }
    if ($motDePasse !== $confirmation) {
        $erreurs[] = 'Les deux mots de passe ne correspondent pas.';
    }
    return $erreurs;
}

/* ---------------------------------------------------------------------------
   Événements
   --------------------------------------------------------------------------- */

// Valeurs du formulaire d'événement : celles envoyées (POST) ou, à défaut, celles de $evenement.
function saisie_evenement(?array $evenement = null): array
{
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $texte = fn (string $champ): string => trim((string) ($_POST[$champ] ?? ''));
        return [
            'titre' => $texte('titre'),
            'description' => $texte('description'),
            'id_categorie' => (int) ($_POST['id_categorie'] ?? 0),
            'id_lieu' => (int) ($_POST['id_lieu'] ?? 0),
            'date_debut' => $texte('date_debut'),
            'heure_debut' => $texte('heure_debut'),
            'date_fin' => $texte('date_fin'),
            'heure_fin' => $texte('heure_fin'),
            'prix' => str_replace(',', '.', $texte('prix')),
            'nb_places' => $texte('nb_places'),
            'reserve_majeurs' => !empty($_POST['reserve_majeurs']),
            'statut' => $texte('statut'),
        ];
    }
    if ($evenement) {
        $debut = new DateTimeImmutable($evenement['date_debut']);
        $fin = new DateTimeImmutable($evenement['date_fin']);
        return [
            'titre' => $evenement['titre'],
            'description' => (string) $evenement['description'],
            'id_categorie' => (int) $evenement['id_categorie'],
            'id_lieu' => (int) $evenement['id_lieu'],
            'date_debut' => $debut->format('Y-m-d'),
            'heure_debut' => $debut->format('H:i'),
            'date_fin' => $fin->format('Y-m-d'),
            'heure_fin' => $fin->format('H:i'),
            'prix' => $evenement['prix'],
            'nb_places' => (string) $evenement['nb_places'],
            'reserve_majeurs' => (bool) $evenement['reserve_majeurs'],
            'statut' => $evenement['statut_evenement'],
        ];
    }
    return [
        'titre' => '', 'description' => '', 'id_categorie' => 0, 'id_lieu' => 0,
        'date_debut' => '', 'heure_debut' => '', 'date_fin' => '', 'heure_fin' => '',
        'prix' => '0', 'nb_places' => '', 'reserve_majeurs' => false, 'statut' => 'brouillon',
    ];
}

// Contrôle la saisie d'un événement.
// $evenement : l'événement modifié (null pour une création).
// Renvoie les erreurs ; si tout est correct, $donnees reçoit les valeurs prêtes pour la base.
function valider_evenement(PDO $pdo, array $saisie, ?array $evenement, ?array &$donnees): array
{
    $erreurs = [];
    $donnees = null;

    if ($saisie['titre'] === '') {
        $erreurs[] = 'Le titre est obligatoire.';
    } elseif (mb_strlen($saisie['titre']) > 150) {
        $erreurs[] = 'Le titre ne doit pas dépasser 150 caractères.';
    }

    $req = $pdo->prepare('SELECT COUNT(*) FROM categorie WHERE id_categorie = :id');
    $req->execute([':id' => $saisie['id_categorie']]);
    if (!$req->fetchColumn()) {
        $erreurs[] = 'Choisissez une catégorie.';
    }

    $req = $pdo->prepare('SELECT capacite_max FROM lieu WHERE id_lieu = :id');
    $req->execute([':id' => $saisie['id_lieu']]);
    $capacite = $req->fetchColumn();
    if ($capacite === false) {
        $erreurs[] = 'Choisissez un lieu.';
    }

    // Dates : début et fin complets, fin après le début, début dans le futur
    // (pour une modification, seulement si la date de début a changé).
    $debut = date_saisie($saisie['date_debut'] . ' ' . $saisie['heure_debut'], 'Y-m-d H:i');
    $fin = date_saisie($saisie['date_fin'] . ' ' . $saisie['heure_fin'], 'Y-m-d H:i');
    if (!$debut) {
        $erreurs[] = 'La date et l\'heure de début ne sont pas valides.';
    }
    if (!$fin) {
        $erreurs[] = 'La date et l\'heure de fin ne sont pas valides.';
    }
    if ($debut && $fin && $fin <= $debut) {
        $erreurs[] = 'La fin de l\'événement doit être après son début.';
    }
    $debutInchange = $evenement && $debut && $debut == new DateTimeImmutable($evenement['date_debut']);
    if ($debut && !$debutInchange && !date_future($pdo, $debut)) {
        $erreurs[] = 'La date de début doit être dans le futur.';
    }

    if (!is_numeric($saisie['prix']) || $saisie['prix'] < 0 || $saisie['prix'] > 999999.99) {
        $erreurs[] = 'Le prix doit être un nombre positif ou nul.';
    }

    $places = filter_var($saisie['nb_places'], FILTER_VALIDATE_INT);
    if ($places === false || $places < 1) {
        $erreurs[] = 'Le nombre de places doit être un entier supérieur ou égal à 1.';
    } elseif ($capacite !== false && $places > (int) $capacite) {
        $erreurs[] = "Le nombre de places ne peut pas dépasser la capacité du lieu ($capacite).";
    }

    if ($evenement) {
        // On ne peut pas descendre sous le nombre de personnes déjà confirmées
        $req = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_evenement = :id AND statut_inscription = 'confirmee'");
        $req->execute([':id' => $evenement['id_evenement']]);
        $confirmes = (int) $req->fetchColumn();
        if ($places !== false && $places < $confirmes) {
            $erreurs[] = "Le nombre de places ne peut pas être inférieur au nombre d'inscrits confirmés ($confirmes).";
        }

        // Passage en « réservé aux majeurs » impossible si des mineurs sont inscrits
        if ($saisie['reserve_majeurs'] && !$evenement['reserve_majeurs']) {
            $req = $pdo->prepare(
                "SELECT COUNT(*) FROM inscription i JOIN utilisateur u ON u.id_utilisateur = i.id_utilisateur
                 WHERE i.id_evenement = :id AND i.statut_inscription <> 'annulee'
                   AND TIMESTAMPDIFF(YEAR, u.date_naissance, :debut) < 18"
            );
            $req->execute([':id' => $evenement['id_evenement'], ':debut' => $debut ? $debut->format('Y-m-d H:i:s') : $evenement['date_debut']]);
            if ($req->fetchColumn() > 0) {
                $erreurs[] = 'Des personnes mineures sont inscrites : l\'événement ne peut pas devenir réservé aux majeurs.';
            }
        }
    } elseif (!in_array($saisie['statut'], ['brouillon', 'publie'], true)) {
        $erreurs[] = 'Statut invalide.';
    }

    if (!$erreurs) {
        $donnees = [
            ':titre' => $saisie['titre'],
            ':description' => $saisie['description'] === '' ? null : $saisie['description'],
            ':id_categorie' => $saisie['id_categorie'],
            ':id_lieu' => $saisie['id_lieu'],
            ':date_debut' => $debut->format('Y-m-d H:i:s'),
            ':date_fin' => $fin->format('Y-m-d H:i:s'),
            ':prix' => round((float) $saisie['prix'], 2),
            ':nb_places' => $places,
            ':reserve_majeurs' => $saisie['reserve_majeurs'] ? 1 : 0,
        ];
    }
    return $erreurs;
}
