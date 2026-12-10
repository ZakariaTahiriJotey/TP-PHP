<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes inscriptions - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mes-inscriptions">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
          <li><a href="mes-inscriptions.php" class="active" aria-current="page">Mes inscriptions</a></li>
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
          <li><span class="user-name">Hugo · organisateur</span></li>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Mes inscriptions</h1>
    <p class="subtitle">Vos inscriptions aux événements à venir.</p>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Date</th>
          <th scope="col">Lieu</th>
          <th scope="col">Statut</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><a href="evenement.php?id=1">Tournoi de futsal inter-promos</a></td>
          <td><time datetime="2026-12-10T14:00">10 déc. 2026 à 14h00</time></td>
          <td>Gymnase municipal</td>
          <td><span class="badge badge-ok">Confirmée</span></td>
          <td>
            <form action="annuler-inscription.php" method="post">
              <input type="hidden" name="inscription_id" value="1">
              <button type="submit" class="btn">Annuler</button>
            </form>
          </td>
        </tr>
        <tr>
          <td><a href="evenement.php?id=2">Soirée de fin de semestre</a></td>
          <td><time datetime="2026-12-12T21:00">12 déc. 2026 à 21h00</time></td>
          <td>Le Comptoir, bar partenaire</td>
          <td><span class="badge badge-warning">Liste d'attente - position 3</span></td>
          <td>
            <form action="annuler-inscription.php" method="post">
              <input type="hidden" name="inscription_id" value="2">
              <button type="submit" class="btn">Annuler</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>

    <!-- Si aucune inscription à venir -->
    <!-- <p class="empty">Vous n'avez aucune inscription à venir. <a href="agenda.php">Voir l'agenda</a></p> -->
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
