<?php
// Navigation réduite sur les pages de connexion et de création de compte.
$navigationPublique = in_array($page, ['connexion', 'inscription'], true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titre) ?> - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="<?= e($classePage) ?>">

  <header class="site-header">
    <div class="container header-inner">
      <a href="agenda.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php"<?= $page === 'agenda' ? ' class="active" aria-current="page"' : '' ?>>Agenda</a></li>
          <?php if (!$navigationPublique): ?>
          <li><a href="mes-inscriptions.php"<?= $page === 'mes-inscriptions' ? ' class="active" aria-current="page"' : '' ?>>Mes inscriptions</a></li>
          <li><a href="historique.php"<?= $page === 'historique' ? ' class="active" aria-current="page"' : '' ?>>Historique</a></li>
          <!-- Visible uniquement pour les organisateurs et administrateurs (à implémenter) -->
          <li><a href="mes-evenements.php"<?= $page === 'mes-evenements' ? ' class="active" aria-current="page"' : '' ?>>Mes événements</a></li>
          <?php endif; ?>
        </ul>
      </nav>
      <?php if (!$navigationPublique): ?>
      <!-- Visible uniquement pour les administrateurs (à implémenter) -->
      <nav class="nav-admin" aria-label="Administration">
        <ul>
          <li><a href="bilan.php"<?= $page === 'bilan' ? ' class="active" aria-current="page"' : '' ?>>Bilan</a></li>
          <li><a href="controle.php"<?= $page === 'controle' ? ' class="active" aria-current="page"' : '' ?>>Contrôle</a></li>
          <li><a href="lieux.php"<?= $page === 'lieux' ? ' class="active" aria-current="page"' : '' ?>>Lieux</a></li>
          <li><a href="categories.php"<?= $page === 'categories' ? ' class="active" aria-current="page"' : '' ?>>Catégories</a></li>
          <li><a href="utilisateurs.php"<?= $page === 'utilisateurs' ? ' class="active" aria-current="page"' : '' ?>>Utilisateurs</a></li>
        </ul>
      </nav>
      <?php endif; ?>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?php if ($navigationPublique): ?>
            <li><a href="connexion.php"<?= $page === 'connexion' ? ' class="active" aria-current="page"' : '' ?>>Connexion</a></li>
            <li><a href="inscription.php"<?= $page === 'inscription' ? ' class="active" aria-current="page"' : '' ?>>Créer un compte</a></li>
          <?php else: ?>
            <?php if ($utilisateurConnecte): ?>
              <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
            <?php endif; ?>
            <li><a href="mon-compte.php"<?= $page === 'mon-compte' ? ' class="active" aria-current="page"' : '' ?>>Mon compte</a></li>
            <li><a href="deconnexion.php">Déconnexion</a></li>
          <?php endif; ?>
        </ul>
      </nav>
    </div>
  </header>
