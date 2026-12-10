<?php
// Ferme la session de l'utilisateur puis renvoie vers l'agenda.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

fermer_session();
header('Location: agenda.php');
exit;
