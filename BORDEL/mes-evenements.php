<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes événements - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mes-evenements">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
          <li><a href="mes-inscriptions.php">Mes inscriptions</a></li>
          <li><a href="historique.php">Historique</a></li>
          <!-- Visible uniquement pour les organisateurs et administrateurs -->
          <li><a href="mes-evenements.php" class="active" aria-current="page">Mes événements</a></li>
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

    <div class="page-head">
      <div>
        <h1>Mes événements</h1>
        <p class="subtitle">Tous vos événements, quel que soit leur statut.</p>
      </div>
      <a href="creer-evenement.php" class="btn btn-primary">Créer un événement</a>
    </div>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Date</th>
          <th scope="col">Statut</th>
          <th scope="col">Inscrits confirmés</th>
          <th scope="col">En attente</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td><a href="evenement.php?id=1">Tournoi de futsal inter-promos</a></td>
          <td><time datetime="2026-12-10T14:00">10 déc. 2026 à 14h00</time></td>
          <td><span class="badge badge-ok">Publié</span></td>
          <td>24</td>
          <td>0</td>
          <td class="actions">
            <a href="liste-inscrits.php?id=1">Inscrits</a>
            <a href="modifier-evenement.php?id=1">Modifier</a>
            <form action="changer-statut-evenement.php" method="post">
              <input type="hidden" name="evenement_id" value="1">
              <input type="hidden" name="statut" value="brouillon">
              <button type="submit" class="btn">Repasser en brouillon</button>
            </form>
          </td>
        </tr>
        <tr>
          <td><a href="evenement.php?id=2">Soirée de fin de semestre</a></td>
          <td><time datetime="2026-12-12T21:00">12 déc. 2026 à 21h00</time></td>
          <td><span class="badge badge-ok">Publié</span></td>
          <td>40</td>
          <td>7</td>
          <td class="actions">
            <a href="liste-inscrits.php?id=2">Inscrits</a>
            <a href="modifier-evenement.php?id=2">Modifier</a>
            <form action="changer-statut-evenement.php" method="post">
              <input type="hidden" name="evenement_id" value="2">
              <input type="hidden" name="statut" value="brouillon">
              <button type="submit" class="btn">Repasser en brouillon</button>
            </form>
          </td>
        </tr>
        <tr>
          <td><a href="evenement.php?id=8">Tournoi de jeux vidéo</a></td>
          <td><time datetime="2027-02-20T14:00">20 févr. 2027 à 14h00</time></td>
          <td><span class="badge badge-draft">Brouillon</span></td>
          <td>0</td>
          <td>0</td>
          <td class="actions">
            <a href="liste-inscrits.php?id=8">Inscrits</a>
            <a href="modifier-evenement.php?id=8">Modifier</a>
            <form action="changer-statut-evenement.php" method="post">
              <input type="hidden" name="evenement_id" value="8">
              <input type="hidden" name="statut" value="publie">
              <button type="submit" class="btn btn-primary">Publier</button>
            </form>
            <form action="supprimer-evenement.php" method="post">
              <input type="hidden" name="evenement_id" value="8">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
