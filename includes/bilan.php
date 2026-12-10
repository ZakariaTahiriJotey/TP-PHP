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
          <li><span class="user-name">Hugo · organisateur</span></li>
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
          <tr>
            <td>Soirée de rentrée</td>
            <td><time datetime="2026-09-25">25 sept. 2026</time></td>
            <td>60</td>
            <td>480,00 €</td>
          </tr>
          <tr>
            <td>Sortie accrobranche</td>
            <td><time datetime="2026-10-17">17 oct. 2026</time></td>
            <td>18</td>
            <td>270,00 €</td>
          </tr>
          <tr>
            <td>Tournoi de pétanque</td>
            <td><time datetime="2026-10-09">9 oct. 2026</time></td>
            <td>20</td>
            <td>0,00 €</td>
          </tr>
        </tbody>
      </table>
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
          <tr>
            <td>Soirée</td>
            <td>92 %</td>
          </tr>
          <tr>
            <td>Sortie</td>
            <td>75 %</td>
          </tr>
          <tr>
            <td>Sport</td>
            <td>68 %</td>
          </tr>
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
