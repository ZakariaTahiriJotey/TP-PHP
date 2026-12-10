<?php 

// 1. Connexion
$pdo = new PDO(
    'mysql:host=localhost;port=3306;dbname=Asso_event;charset=utf8mb4',
    'root',   // utilisateur
    '',       // mot de passe (vide par défaut sur WampServer)
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,         // une erreur SQL arrête le script avec un message clair
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,    // chaque ligne arrive en tableau associatif
        PDO::ATTR_EMULATE_PREPARES => false,
    ]
);