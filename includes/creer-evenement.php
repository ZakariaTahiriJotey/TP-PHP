<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un événement - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-creer-evenement">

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
    <h1>Créer un événement</h1>

    <!-- Messages d'erreur éventuels -->
    <div class="alert alert-error" role="alert">
      <ul>
        <li>Le titre est obligatoire.</li>
      </ul>
    </div>

    <form action="creer-evenement.php" method="post" class="form">
      <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"></textarea>
      </div>

      <div class="form-group">
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
          <option value="">— Choisir une catégorie —</option>
          <option value="1">Conférence</option>
          <option value="2">Culture</option>
          <option value="3">Soirée</option>
          <option value="4">Sortie</option>
          <option value="5">Sport</option>
        </select>
      </div>

      <div class="form-group">
        <label for="lieu_id">Lieu</label>
        <select id="lieu_id" name="lieu_id" required>
          <option value="">— Choisir un lieu —</option>
          <option value="1">Amphithéâtre A</option>
          <option value="2">Foyer des étudiants</option>
          <option value="3">Gymnase municipal</option>
          <option value="4">Le Comptoir, bar partenaire</option>
          <option value="5">Musée des Confluences</option>
        </select>
      </div>

      <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" required>
      </div>

      <div class="form-group">
        <label for="heure">Heure</label>
        <input type="time" id="heure" name="heure" required>
      </div>

      <div class="form-group">
        <label for="prix">Prix (€) - 0 pour un événement gratuit</label>
        <input type="number" id="prix" name="prix" min="0" step="0.01" value="0" required>
      </div>

      <div class="form-group">
        <label for="places">Nombre de places</label>
        <input type="number" id="places" name="places" min="1" required>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="reserve_majeurs" value="1">
          Réservé aux majeurs
        </label>
      </div>

      <div class="form-group">
        <label for="statut">Statut</label>
        <select id="statut" name="statut" required>
          <option value="brouillon">Brouillon</option>
          <option value="publie">Publié</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Créer l'événement</button>
      <a href="mes-evenements.php" class="btn">Annuler</a>
    </form>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
