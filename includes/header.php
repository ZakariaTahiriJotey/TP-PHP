<?php
// En-tête commun des pages (du <!DOCTYPE> jusqu'à la fin du <header>).
//
// Variables à définir dans la page avant l'include :
//   $titrePage   (obligatoire) texte affiché dans l'onglet, avant « - Asso'Event »
//   $pageActive  (facultatif)  lien du menu à mettre en surbrillance ; par défaut, la page courante
//   $navPublique (facultatif)  true pour le menu des visiteurs (connexion, création de compte)
//
// Utilise e() (includes/fonctions.php) et $utilisateurConnecte (includes/session.php) s'il existe.

$pageCourante = basename($_SERVER['SCRIPT_NAME'], '.php');
$pageActive = $pageActive ?? $pageCourante . '.php';
$navPublique = $navPublique ?? false;
$utilisateurConnecte = $utilisateurConnecte ?? null;

// Affiche un lien du menu, marqué comme actif s'il correspond à la page en cours.
$lienMenu = function (string $url, string $libelle) use ($pageActive): string {
    $actif = $url === $pageActive ? ' class="active" aria-current="page"' : '';
    // Le "\n" final remplace le retour à la ligne que PHP supprime après une balise de fermeture.
    return '<li><a href="' . e($url) . '"' . $actif . '>' . e($libelle) . '</a></li>' . "\n";
};
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($titrePage) ?> - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-<?= e($pageCourante) ?>">

  <header class="site-header">
    <div class="container header-inner">
      <span class="logo">Asso'Event</span>
<?php if ($navPublique): ?>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <?= $lienMenu('agenda.php', 'Agenda') ?>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?= $lienMenu('connexion.php', 'Connexion') ?>
          <?= $lienMenu('inscription.php', 'Créer un compte') ?>
        </ul>
      </nav>
<?php else: ?>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <?= $lienMenu('agenda.php', 'Agenda') ?>
          <?= $lienMenu('mes-inscriptions.php', 'Mes inscriptions') ?>
          <?= $lienMenu('historique.php', 'Historique') ?>
          <!-- Visible uniquement pour les organisateurs et administrateurs -->
          <?= $lienMenu('mes-evenements.php', 'Mes événements') ?>
        </ul>
      </nav>
      <!-- Visible uniquement pour les administrateurs -->
      <nav class="nav-admin" aria-label="Administration">
        <ul>
          <?= $lienMenu('bilan.php', 'Bilan') ?>
          <?= $lienMenu('controle.php', 'Contrôle') ?>
          <?= $lienMenu('lieux.php', 'Lieux') ?>
          <?= $lienMenu('categories.php', 'Catégories') ?>
          <?= $lienMenu('utilisateurs.php', 'Utilisateurs') ?>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?php if ($utilisateurConnecte): ?>
            <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
          <?php endif; ?>
          <?= $lienMenu('mon-compte.php', 'Mon compte') ?>
          <?php if ($utilisateurConnecte): ?>
            <!-- Déconnexion : uniquement si quelqu'un est connecté -->
            <li><a href="deconnexion.php">Déconnexion</a></li>
          <?php endif; ?>
        </ul>
      </nav>
<?php endif; ?>
    </div>
  </header>

