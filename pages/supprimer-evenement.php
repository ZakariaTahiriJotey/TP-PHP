<?php
// Supprime définitivement un événement depuis « Mes événements ».
// Seuls les brouillons peuvent être supprimés : un événement publié s'annule
// (changer-statut-evenement.php), pour garder la trace des inscriptions.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
// Réservé aux organisateurs et administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'organisateur', 'administrateur');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: mes-evenements.php');
    exit;
}
exiger_csrf($utilisateurConnecte);

$idEvenement = (int) ($_POST['evenement_id'] ?? 0);
$req = $pdo->prepare('SELECT id_utilisateur, titre, statut_evenement FROM evenement WHERE id_evenement = :id');
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

if (!$evenement || ((int) $evenement['id_utilisateur'] !== (int) $utilisateurConnecte['id_utilisateur']
        && !a_role($utilisateurConnecte, 'administrateur'))) {
    definir_message('error', 'Événement introuvable.');
} elseif ($evenement['statut_evenement'] !== 'brouillon') {
    definir_message('error', 'Seul un brouillon peut être supprimé. Un événement publié doit être annulé.');
} else {
    // Les anciennes inscriptions (annulées) sont supprimées avec lui (ON DELETE CASCADE)
    $req = $pdo->prepare("DELETE FROM evenement WHERE id_evenement = :id AND statut_evenement = 'brouillon'");
    $req->execute([':id' => $idEvenement]);
    definir_message('success', 'L\'événement « ' . $evenement['titre'] . ' » a été supprimé.');
}
header('Location: mes-evenements.php');
exit;
