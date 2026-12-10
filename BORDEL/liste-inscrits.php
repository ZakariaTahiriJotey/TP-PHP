<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des inscrits - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-liste-inscrits">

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

    <p class="breadcrumb"><a href="mes-evenements.php">← Retour à mes événements</a></p>
    <h1>Liste des inscrits</h1>
    <p class="subtitle">Soirée de fin de semestre · <time datetime="2026-12-12T21:00">12 déc. 2026 à 21h00</time></p>

    <section aria-labelledby="confirmes-titre">
      <h2 id="confirmes-titre">Inscriptions confirmées (2)</h2>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">N°</th>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Date d'inscription</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Camille Martin</td>
          <td>camille.martin@exemple.fr</td>
          <td><time datetime="2026-11-20T09:12">20 nov. 2026 à 09h12</time></td>
        </tr>
        <tr>
          <td>2</td>
          <td>Lucas Bernard</td>
          <td>lucas.bernard@exemple.fr</td>
          <td><time datetime="2026-11-20T10:03">20 nov. 2026 à 10h03</time></td>
        </tr>
      </tbody>
      </table>
    </section>

    <section aria-labelledby="attente-titre">
      <h2 id="attente-titre">Liste d'attente (1)</h2>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">N°</th>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Date d'inscription</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Sarah Petit</td>
          <td>sarah.petit@exemple.fr</td>
          <td><time datetime="2026-11-28T18:45">28 nov. 2026 à 18h45</time></td>
        </tr>
      </tbody>
      </table>
    </section>

    <section aria-labelledby="annules-titre">
      <h2 id="annules-titre">Inscriptions annulées (1)</h2>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">N°</th>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Date d'inscription</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>1</td>
          <td>Nathan Roux</td>
          <td>nathan.roux@exemple.fr</td>
          <td><time datetime="2026-11-22T14:30">22 nov. 2026 à 14h30</time></td>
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
