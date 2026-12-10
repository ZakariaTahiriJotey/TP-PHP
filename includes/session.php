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
