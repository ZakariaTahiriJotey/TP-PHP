<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Événements passés auxquels l'utilisateur était inscrit (inscription confirmée)
$req = $pdo->prepare(
    'SELECT e.id_evenement, e.titre, e.date_debut, c.nom_categorie, l.nom_lieu
     FROM inscription i
     JOIN evenement e ON i.id_evenement = e.id_evenement
     JOIN categorie c ON e.id_categorie = c.id_categorie
     JOIN lieu l ON e.id_lieu = l.id_lieu
     WHERE i.id_utilisateur = :id
       AND i.statut_inscription = \'confirmee\'
       AND e.statut_evenement = \'publie\'
       AND e.date_fin < NOW()
     ORDER BY e.date_debut DESC'
);
$req->execute([':id' => $utilisateurConnecte['id_utilisateur']]);
$evenements = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Historique - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-historique">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
          <li><a href="mes-inscriptions.php">Mes inscriptions</a></li>
          <li><a href="historique.php" class="active" aria-current="page">Historique</a></li>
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

    <h1>Historique</h1>
    <p class="subtitle">Les événements passés auxquels vous avez participé.</p>

    <?php if (empty($evenements)): ?>
      <p class="empty">Vous n'avez participé à aucun événement pour le moment.</p>
    <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Catégorie</th>
          <th scope="col">Date</th>
          <th scope="col">Lieu</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($evenements as $evt): ?>
        <tr>
          <td><a href="evenement.php?id=<?= e($evt['id_evenement']) ?>"><?= e($evt['titre']) ?></a></td>
          <td><?= e($evt['nom_categorie']) ?></td>
          <td><time datetime="<?= e(date_iso($evt['date_debut'])) ?>"><?= e(date_courte($evt['date_debut'])) ?></time></td>
          <td><?= e($evt['nom_lieu']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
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
