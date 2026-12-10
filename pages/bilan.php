<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Recette des événements publiés et terminés
$recettes = $pdo->query(
    'SELECT e.titre, e.date_debut, COUNT(i.id_inscription) AS nb_confirmes,
            e.prix * COUNT(i.id_inscription) AS recette
     FROM evenement e
     LEFT JOIN inscription i ON e.id_evenement = i.id_evenement
                            AND i.statut_inscription = \'confirmee\'
     WHERE e.statut_evenement = \'publie\' AND e.date_fin < NOW()
     GROUP BY e.id_evenement, e.titre, e.date_debut, e.prix
     ORDER BY recette DESC'
)->fetchAll();

// Taux de remplissage (inscrits confirmés / places) des événements publiés, par catégorie
$remplissage = $pdo->query(
    'SELECT c.nom_categorie,
            COALESCE(ROUND(100.0 * SUM(COALESCE(i.nb_confirmes, 0)) / NULLIF(SUM(e.nb_places), 0)), 0) AS taux
     FROM categorie c
     LEFT JOIN evenement e ON c.id_categorie = e.id_categorie
                          AND e.statut_evenement = \'publie\'
     LEFT JOIN (
         SELECT id_evenement, COUNT(*) AS nb_confirmes
         FROM inscription
         WHERE statut_inscription = \'confirmee\'
         GROUP BY id_evenement
     ) i ON e.id_evenement = i.id_evenement
     GROUP BY c.id_categorie, c.nom_categorie
     ORDER BY taux DESC'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Bilan - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-bilan">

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
          <li><a href="bilan.php" class="active" aria-current="page">Bilan</a></li>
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

    <h1>Bilan</h1>

    <section aria-labelledby="recettes-titre">
      <h2 id="recettes-titre">Recette par événement passé</h2>
      <p class="subtitle">Événements publiés, de la recette la plus élevée à la plus faible.</p>
      <?php if (empty($recettes)): ?>
        <p class="empty">Aucun événement passé pour le moment.</p>
      <?php else: ?>
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Événement</th>
            <th scope="col">Date</th>
            <th scope="col">Inscrits confirmés</th>
            <th scope="col">Recette</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recettes as $ligne): ?>
          <tr>
            <td><?= e($ligne['titre']) ?></td>
            <td><time datetime="<?= e(date_iso($ligne['date_debut'], false)) ?>"><?= e(date_courte($ligne['date_debut'], false)) ?></time></td>
            <td><?= e($ligne['nb_confirmes']) ?></td>
            <td><?= e(number_format((float) $ligne['recette'], 2, ',', ' ')) ?> €</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <?php endif; ?>
    </section>

    <section aria-labelledby="remplissage-titre">
      <h2 id="remplissage-titre">Taux de remplissage par catégorie</h2>
      <table class="table">
        <thead>
          <tr>
            <th scope="col">Catégorie</th>
            <th scope="col">Taux de remplissage</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($remplissage as $ligne): ?>
          <tr>
            <td><?= e($ligne['nom_categorie']) ?></td>
            <td><?= e((int) $ligne['taux']) ?> %</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </section>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
