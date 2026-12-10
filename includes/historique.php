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
          <li><span class="user-name">Hugo · organisateur</span></li>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Historique</h1>
    <p class="subtitle">Les événements passés auxquels vous avez participé.</p>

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
        <tr>
          <td><a href="evenement.php?id=10">Rentrée des associations</a></td>
          <td>Culture</td>
          <td><time datetime="2026-09-18T17:00">18 sept. 2026 à 17h00</time></td>
          <td>Foyer des étudiants</td>
        </tr>
        <tr>
          <td><a href="evenement.php?id=11">Tournoi de pétanque</a></td>
          <td>Sport</td>
          <td><time datetime="2026-10-09T15:00">9 oct. 2026 à 15h00</time></td>
          <td>Gymnase municipal</td>
        </tr>
      </tbody>
    </table>

    <!-- Si aucun événement passé -->
    <!-- <p class="empty">Vous n'avez participé à aucun événement pour le moment.</p> -->
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
