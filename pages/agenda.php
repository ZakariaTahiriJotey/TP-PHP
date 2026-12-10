<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Filtre éventuel par catégorie : agenda.php?categorie=ID
$idCategorie = (int) ($_GET['categorie'] ?? 0);

$categories = $pdo->query('SELECT id_categorie, nom_categorie FROM categorie ORDER BY nom_categorie')->fetchAll();

// Événements publiés à venir, avec le nombre de places restantes
$sql = 'SELECT e.id_evenement, e.titre, e.date_debut, e.prix, e.reserve_majeurs, e.nb_places,
               l.nom_lieu, c.nom_categorie,
               e.nb_places - COUNT(i.id_inscription) AS places_restantes
        FROM evenement e
        JOIN lieu l ON e.id_lieu = l.id_lieu
        JOIN categorie c ON e.id_categorie = c.id_categorie
        LEFT JOIN inscription i ON e.id_evenement = i.id_evenement
                               AND i.statut_inscription = \'confirmee\'
        WHERE e.statut_evenement = \'publie\' AND e.date_debut > NOW()';
$parametres = [];
if ($idCategorie > 0) {
    $sql .= ' AND e.id_categorie = :categorie';
    $parametres[':categorie'] = $idCategorie;
}
$sql .= ' GROUP BY e.id_evenement, e.titre, e.date_debut, e.prix, e.reserve_majeurs, e.nb_places, l.nom_lieu, c.nom_categorie
          ORDER BY e.date_debut';
$req = $pdo->prepare($sql);
$req->execute($parametres);
$evenements = $req->fetchAll();

$peutCreer = $utilisateurConnecte && in_array($utilisateurConnecte['role'], ['organisateur', 'administrateur'], true);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Agenda - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-agenda">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php" class="active" aria-current="page">Agenda</a></li>
          <li><a href="mes-inscriptions.php">Mes inscriptions</a></li>
          <li><a href="historique.php">Historique</a></li>
          <!-- Visible uniquement pour les organisateurs et administrateurs -->
          <li><a href="mes-evenements.php">Mes événements</a></li>
        </ul>
      </nav>
      <!-- Visible uniquement pour les administrateurs -->
      <nav class="nav-admin" aria-label="Administration">
        <ul>
          <li><a href="bilan.php">Bilan</a></li>
          <li><a href="controle.php">Contrôle</a></li>
          <li><a href="lieux.php">Lieux</a></li>
          <li><a href="categories.php">Catégories</a></li>
          <li><a href="utilisateurs.php">Utilisateurs</a></li>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?php if ($utilisateurConnecte): ?>
            <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
          <?php endif; ?>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <div class="page-head">
      <div>
        <h1>Agenda</h1>
        <p class="subtitle">Les prochains événements de l'association, du plus proche au plus lointain.</p>
      </div>
      <?php if ($peutCreer): ?>
        <a href="creer-evenement.php" class="btn btn-primary">Créer un événement</a>
      <?php endif; ?>
    </div>

    <nav class="filters" aria-label="Filtrer par catégorie">
      <a href="agenda.php" class="chip<?= $idCategorie === 0 ? ' active' : '' ?>">Toutes</a>
      <?php foreach ($categories as $categorie): ?>
        <a href="agenda.php?categorie=<?= e($categorie['id_categorie']) ?>" class="chip<?= $idCategorie === (int) $categorie['id_categorie'] ? ' active' : '' ?>"><?= e($categorie['nom_categorie']) ?></a>
      <?php endforeach; ?>
    </nav>

    <?php if (empty($evenements)): ?>
      <p class="empty">Aucun événement à venir pour le moment.</p>
    <?php else: ?>
    <ul class="event-list">
      <?php foreach ($evenements as $evt):
          $date = new DateTime($evt['date_debut']);
          $restantes = (int) $evt['places_restantes']; ?>
      <li>
        <a href="evenement.php?id=<?= e($evt['id_evenement']) ?>" class="event-card">
          <div class="event-date">
            <span class="day"><?= e($date->format('j')) ?></span>
            <span class="month"><?= e(ucfirst(mois_court($date))) ?></span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category"><?= e($evt['nom_categorie']) ?></span>
              <?php if ($evt['reserve_majeurs']): ?>
                <span class="badge badge-age">Réservé aux majeurs</span>
              <?php endif; ?>
            </div>
            <h2 class="event-title"><?= e($evt['titre']) ?></h2>
            <p class="event-details"><?= e($date->format('G\hi')) ?> · <?= e($evt['nom_lieu']) ?></p>
          </div>
          <div class="event-side">
            <span class="event-price"><?= e(prix_fr($evt['prix'])) ?></span>
            <?php if ($restantes <= 0): ?>
              <span class="badge badge-full">Complet - liste d'attente</span>
            <?php else: ?>
              <span class="badge <?= $restantes <= 5 ? 'badge-warning' : 'badge-ok' ?>"><?= e($restantes) ?> place<?= $restantes > 1 ? 's' : '' ?> restante<?= $restantes > 1 ? 's' : '' ?></span>
            <?php endif; ?>
          </div>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
