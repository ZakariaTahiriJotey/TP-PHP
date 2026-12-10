<?php
// Ferme la session de l'utilisateur puis renvoie vers l'agenda.
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

fermer_session();
session_start(); // nouvelle session vide, juste pour le message de confirmation
definir_message('success', 'Vous êtes déconnecté.');
header('Location: agenda.php');
exit;
