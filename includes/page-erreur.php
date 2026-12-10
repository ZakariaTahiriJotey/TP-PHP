<?php
// Contenu d'une page d'erreur (accès refusé, formulaire expiré…).
// Affiché par afficher_erreur() (includes/session.php), qui définit $titrePage et $messageErreur.
?>
  <main class="container">

    <h1><?= e($titrePage) ?></h1>
    <p class="alert alert-error" role="alert"><?= e($messageErreur) ?></p>
    <p><a href="agenda.php" class="btn">Retour à l'agenda</a></p>

  </main>
