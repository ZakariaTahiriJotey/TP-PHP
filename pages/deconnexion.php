<?php
// Ferme la session de l'utilisateur puis renvoie vers l'agenda.
session_start();
$_SESSION = [];
session_destroy();
header('Location: agenda.php');
exit;
