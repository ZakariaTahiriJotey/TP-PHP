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
          <li><span class="user-name">Hugo · organisateur</span></li>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <div class="alert alert-success" role="status">
      Votre inscription au « Tournoi de futsal inter-promos » est confirmée.
    </div>

    <div class="page-head">
      <div>
        <h1>Agenda</h1>
        <p class="subtitle">Les prochains événements de l'association, du plus proche au plus lointain.</p>
      </div>
      <a href="creer-evenement.php" class="btn btn-primary">Créer un événement</a>
    </div>

    <nav class="filters" aria-label="Filtrer par catégorie">
      <a href="agenda.php" class="chip active">Toutes</a>
      <a href="agenda.php?categorie=soiree" class="chip">Soirée</a>
      <a href="agenda.php?categorie=sport" class="chip">Sport</a>
      <a href="agenda.php?categorie=culture" class="chip">Culture</a>
      <a href="agenda.php?categorie=conference" class="chip">Conférence</a>
      <a href="agenda.php?categorie=sortie" class="chip">Sortie</a>
    </nav>

    <ul class="event-list">

      <li>
        <a href="evenement.php?id=1" class="event-card">
          <div class="event-date">
            <span class="day">10</span>
            <span class="month">Déc.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Sport</span>
            </div>
            <h2 class="event-title">Tournoi de futsal inter-promos</h2>
            <p class="event-details">14h00 · Gymnase municipal</p>
          </div>
          <div class="event-side">
            <span class="event-price">Gratuit</span>
            <span class="badge badge-ok">6 places restantes</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=2" class="event-card">
          <div class="event-date">
            <span class="day">12</span>
            <span class="month">Déc.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Soirée</span>
              <span class="badge badge-age">Réservé aux majeurs</span>
            </div>
            <h2 class="event-title">Soirée de fin de semestre</h2>
            <p class="event-details">21h00 · Le Comptoir, bar partenaire</p>
          </div>
          <div class="event-side">
            <span class="event-price">8 €</span>
            <span class="badge badge-full">Complet - liste d'attente</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=3" class="event-card">
          <div class="event-date">
            <span class="day">15</span>
            <span class="month">Déc.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Conférence</span>
            </div>
            <h2 class="event-title">Conférence : métiers de la cybersécurité</h2>
            <p class="event-details">18h30 · Amphithéâtre A</p>
          </div>
          <div class="event-side">
            <span class="event-price">Gratuit</span>
            <span class="badge badge-ok">42 places restantes</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=4" class="event-card">
          <div class="event-date">
            <span class="day">17</span>
            <span class="month">Déc.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Sortie</span>
            </div>
            <h2 class="event-title">Visite du musée des Confluences</h2>
            <p class="event-details">10h00 · Musée des Confluences</p>
          </div>
          <div class="event-side">
            <span class="event-price">5 €</span>
            <span class="badge badge-warning">3 places restantes</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=5" class="event-card">
          <div class="event-date">
            <span class="day">14</span>
            <span class="month">Janv.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Soirée</span>
              <span class="badge badge-age">Réservé aux majeurs</span>
            </div>
            <h2 class="event-title">Afterwork de rentrée</h2>
            <p class="event-details">19h00 · Foyer des étudiants</p>
          </div>
          <div class="event-side">
            <span class="event-price">3 €</span>
            <span class="badge badge-ok">25 places restantes</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=6" class="event-card">
          <div class="event-date">
            <span class="day">21</span>
            <span class="month">Janv.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Culture</span>
            </div>
            <h2 class="event-title">Atelier théâtre d'improvisation</h2>
            <p class="event-details">18h00 · Foyer des étudiants</p>
          </div>
          <div class="event-side">
            <span class="event-price">Gratuit</span>
            <span class="badge badge-full">Complet - liste d'attente</span>
          </div>
        </a>
      </li>

      <li>
        <a href="evenement.php?id=7" class="event-card">
          <div class="event-date">
            <span class="day">5</span>
            <span class="month">Févr.</span>
          </div>
          <div class="event-info">
            <div class="event-meta">
              <span class="event-category">Sortie</span>
            </div>
            <h2 class="event-title">Sortie ski à la journée</h2>
            <p class="event-details">6h30 · Départ parking de l'école</p>
          </div>
          <div class="event-side">
            <span class="event-price">35 €</span>
            <span class="badge badge-ok">11 places restantes</span>
          </div>
        </a>
      </li>

    </ul>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
