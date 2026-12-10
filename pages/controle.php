<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Inscriptions non annulées de personnes mineures à la date d'un événement réservé aux majeurs
$anomalies = $pdo->query(
    'SELECT u.prenom, u.nom_utilisateur, u.date_naissance,
            TIMESTAMPDIFF(YEAR, u.date_naissance, e.date_debut) AS age,
            e.id_evenement, e.titre, e.date_debut, i.statut_inscription
     FROM inscription i
     JOIN utilisateur u ON i.id_utilisateur = u.id_utilisateur
     JOIN evenement e ON i.id_evenement = e.id_evenement
     WHERE e.reserve_majeurs = TRUE
       AND i.statut_inscription <> \'annulee\'
       AND TIMESTAMPDIFF(YEAR, u.date_naissance, e.date_debut) < 18
     ORDER BY e.date_debut, u.nom_utilisateur'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Contrôle - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-controle">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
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
          <li><a href="controle.php" class="active" aria-current="page">Contrôle</a></li>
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

    <h1>Contrôle</h1>
    <p class="subtitle">Inscriptions non annulées de personnes mineures à la date de l'événement, à des événements réservés aux majeurs.</p>

    <?php if (empty($anomalies)): ?>
      <p class="empty">Aucune inscription non conforme.</p>
    <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Participant</th>
          <th scope="col">Date de naissance</th>
          <th scope="col">Âge à la date de l'événement</th>
          <th scope="col">Événement</th>
          <th scope="col">Date de l'événement</th>
          <th scope="col">Statut</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($anomalies as $ligne):
            [$libelle, $classe] = badge_inscription($ligne['statut_inscription']); ?>
        <tr>
          <td><?= e($ligne['prenom'] . ' ' . $ligne['nom_utilisateur']) ?></td>
          <td><time datetime="<?= e(date_iso($ligne['date_naissance'], false)) ?>"><?= e(date_courte($ligne['date_naissance'], false)) ?></time></td>
          <td><?= e($ligne['age']) ?> ans</td>
          <td><a href="evenement.php?id=<?= e($ligne['id_evenement']) ?>"><?= e($ligne['titre']) ?></a></td>
          <td><time datetime="<?= e(date_iso($ligne['date_debut'], false)) ?>"><?= e(date_courte($ligne['date_debut'], false)) ?></time></td>
          <td><span class="badge <?= e($classe) ?>"><?= e($libelle) ?></span></td>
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
