<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Soirée de fin de semestre - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-evenement">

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

    <p class="breadcrumb"><a href="agenda.php">← Retour à l'agenda</a></p>

    <article class="event-detail">
      <header class="event-detail-head">
        <div class="event-meta">
          <span class="event-category">Soirée</span>
          <span class="badge badge-age">Réservé aux majeurs</span>
          <!-- Uniquement si l'événement est un brouillon (visible par son organisateur et les administrateurs) -->
          <span class="badge badge-draft">Brouillon</span>
        </div>
        <h1>Soirée de fin de semestre</h1>
      </header>

      <dl class="event-facts">
        <dt>Date</dt>
        <dd><time datetime="2026-12-12T21:00">Samedi 12 décembre 2026 à 21h00</time></dd>

        <dt>Lieu</dt>
        <dd>
          <strong>Le Comptoir, bar partenaire</strong>
          <address>
            14 rue de la République<br>
            69002 Lyon
          </address>
        </dd>

        <dt>Organisateur</dt>
        <dd>Hugo</dd>

        <dt>Prix</dt>
        <dd>8 €</dd>

        <dt>Places</dt>
        <dd><span class="badge badge-full">Complet</span></dd>
      </dl>

      <section class="event-description">
        <h2>Description</h2>
        <p>Pour fêter la fin du semestre, retrouvons-nous au Comptoir pour une soirée entre étudiants.</p>
      </section>

      <section class="event-registration" aria-labelledby="inscription-titre">
        <h2 id="inscription-titre">Inscription</h2>

        <!-- Afficher UN SEUL des cas suivants selon la situation -->

        <!-- Cas 1 : visiteur non connecté -->
        <!--
        <p>Vous devez être connecté pour vous inscrire.</p>
        <p><a href="connexion.php" class="btn btn-primary">Se connecter</a> <a href="inscription.php" class="btn">Créer un compte</a></p>
        -->

        <!-- Cas 2 : connecté, pas encore inscrit, des places restantes -->
        <!--
        <form action="sinscrire.php" method="post">
          <input type="hidden" name="evenement_id" value="2">
          <button type="submit" class="btn btn-primary">S'inscrire</button>
        </form>
        -->

        <!-- Cas 3 : connecté, pas encore inscrit, événement complet -->
        <form action="sinscrire.php" method="post">
          <input type="hidden" name="evenement_id" value="2">
          <p>Cet événement est complet. Vous pouvez rejoindre la liste d'attente.</p>
          <button type="submit" class="btn btn-primary">Rejoindre la liste d'attente</button>
        </form>

        <!-- Cas 4 : déjà inscrit, inscription confirmée -->
        <!--
        <p><span class="badge badge-ok">Inscription confirmée</span></p>
        <form action="annuler-inscription.php" method="post">
          <input type="hidden" name="inscription_id" value="12">
          <button type="submit" class="btn">Annuler mon inscription</button>
        </form>
        -->

        <!-- Cas 5 : déjà inscrit, en liste d'attente -->
        <!--
        <p><span class="badge badge-warning">Liste d'attente – position 3</span></p>
        <form action="annuler-inscription.php" method="post">
          <input type="hidden" name="inscription_id" value="12">
          <button type="submit" class="btn">Annuler mon inscription</button>
        </form>
        -->

        <!-- Cas 6 : inscription annulée (possibilité de se réinscrire) -->
        <!--
        <p><span class="badge badge-full">Inscription annulée</span></p>
        -->

        <!-- Cas 7 : connecté mais mineur sur un événement réservé aux majeurs -->
        <!--
        <p class="alert alert-error" role="alert">Cet événement est réservé aux personnes majeures.</p>
        -->
      </section>
    </article>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
