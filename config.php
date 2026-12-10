<?php

// Paramètres de connexion à la base de données 

// Adresse du serveur MySQL ("localhost" avec WampServer)
define('DB_HOST', 'localhost');

// Nom de la base créée par creation.sql
define('DB_NAME', 'asso_event');

// Identifiant MySQL (WampServer : "root" par défaut)
define('DB_USER', 'root');

// Mot de passe MySQL (WampServer : vide par défaut)
define('DB_PASS', '');

// Jeu de caractères : utf8mb4 gère les accents et les emojis
define('DB_CHARSET', 'utf8mb4');

// Paramètres généraux du site 

// Fuseau horaire de PHP : toutes les dates calculées en PHP
// (date(), new DateTime()) utiliseront celui-ci. À garder
// cohérent partout dans le site (consigne du sujet sur les dates).
date_default_timezone_set('Europe/Paris');
