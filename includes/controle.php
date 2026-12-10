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
          <li><span class="user-name">Hugo · organisateur</span></li>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Contrôle</h1>
    <p class="subtitle">Inscriptions non annulées de personnes mineures à la date de l'événement, à des événements réservés aux majeurs.</p>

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
        <tr>
          <td>Emma Laurent</td>
          <td><time datetime="2008-12-20">20 déc. 2008</time></td>
          <td>17 ans</td>
          <td><a href="evenement.php?id=2">Soirée de fin de semestre</a></td>
          <td><time datetime="2026-12-12">12 déc. 2026</time></td>
          <td><span class="badge badge-ok">Confirmée</span></td>
        </tr>
      </tbody>
    </table>

    <!-- Si aucune anomalie -->
    <!-- <p class="empty">Aucune inscription non conforme.</p> -->
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
