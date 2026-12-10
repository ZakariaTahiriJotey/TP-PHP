<?php
// Change le statut d'un événement depuis « Mes événements ».
// Reçoit evenement_id et statut (publie, brouillon ou annule), puis revient sur mes-evenements.php.
//   brouillon -> publie    : l'événement ne doit pas avoir commencé
//   publie    -> brouillon : seulement si personne n'est inscrit
//   publie    -> annule    : toutes les inscriptions sont annulées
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

// Mémorise le message, puis revient sur « Mes événements ».
function retour_mes_evenements(string $type, string $message): void
{
    definir_message($type, $message);
    header('Location: mes-evenements.php');
    exit;
}

$idEvenement = (int) ($_POST['evenement_id'] ?? 0);
$nouveauStatut = $_POST['statut'] ?? '';

$pdo->beginTransaction();
$req = $pdo->prepare('SELECT id_utilisateur, titre, date_debut, statut_evenement FROM evenement WHERE id_evenement = :id FOR UPDATE');
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

// Même message pour « n'existe pas » et « pas à vous » : on ne dévoile pas les événements des autres
if (!$evenement || ((int) $evenement['id_utilisateur'] !== (int) $utilisateurConnecte['id_utilisateur']
        && !a_role($utilisateurConnecte, 'administrateur'))) {
    $pdo->rollBack();
    retour_mes_evenements('error', 'Événement introuvable.');
}

$req = $pdo->prepare("SELECT COUNT(*) FROM inscription WHERE id_evenement = :id AND statut_inscription <> 'annulee'");
$req->execute([':id' => $idEvenement]);
$nbInscrits = (int) $req->fetchColumn();
$commence = new DateTime($evenement['date_debut']) <= new DateTime();
$ancienStatut = $evenement['statut_evenement'];

$erreur = match (true) {
    !in_array([$ancienStatut, $nouveauStatut], [['brouillon', 'publie'], ['publie', 'brouillon'], ['publie', 'annule']], true)
        => 'Ce changement de statut n\'est pas possible.',
    $commence => 'L\'événement a déjà commencé : son statut ne peut plus changer.',
    $nouveauStatut === 'brouillon' && $nbInscrits > 0
        => 'Des personnes sont inscrites : l\'événement ne peut plus repasser en brouillon. Vous pouvez l\'annuler.',
    default => null,
};
if ($erreur) {
    $pdo->rollBack();
    retour_mes_evenements('error', $erreur);
}

$req = $pdo->prepare('UPDATE evenement SET statut_evenement = :statut WHERE id_evenement = :id');
$req->execute([':statut' => $nouveauStatut, ':id' => $idEvenement]);

if ($nouveauStatut === 'annule') {
    // Plus personne n'est attendu à un événement annulé
    $req = $pdo->prepare("UPDATE inscription SET statut_inscription = 'annulee' WHERE id_evenement = :id AND statut_inscription <> 'annulee'");
    $req->execute([':id' => $idEvenement]);
}
$pdo->commit();

$messages = [
    'publie' => 'L\'événement « %s » est publié : il apparaît dans l\'agenda.',
    'brouillon' => 'L\'événement « %s » est repassé en brouillon.',
    'annule' => 'L\'événement « %s » est annulé' . ($nbInscrits > 0 ? " et ses $nbInscrits inscription(s) aussi." : '.'),
];
retour_mes_evenements('success', sprintf($messages[$nouveauStatut], $evenement['titre']));
