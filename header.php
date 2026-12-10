<?php

require_once __DIR__ . '/helpers.php';
demarrerSession();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($titre ?? "Asso'Event") ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<header>
    <a href="index.php">Asso'Event</a>
    <nav>
        <a href="index.php">Agenda</a>
        <?php if (empty($_SESSION['user_id'])): ?>
            <a href="inscription.php">S'inscrire</a>
            <a href="connexion.php">Connexion</a>
        <?php else: ?>
            <a href="deconnexion.php">Déconnexion</a>
        <?php endif; ?>
    </nav>
</header>
<main>
<?php foreach (recupererFlashs() as $flash): ?>
    <!-- Les messages flash s'affichent une seule fois puis disparaissent -->
    <p class="flash flash-<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
<?php endforeach; ?>
