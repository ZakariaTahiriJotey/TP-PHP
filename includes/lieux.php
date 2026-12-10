<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lieux - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-lieux">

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
          <li><a href="controle.php">Contrôle</a></li>
          <li><a href="lieux.php" class="active" aria-current="page">Lieux</a></li>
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

    <h1>Lieux</h1>

    <!-- Message de confirmation / d'erreur éventuel (ex. : suppression impossible si le lieu est utilisé) -->
    <div class="alert alert-error" role="alert">
      Ce lieu ne peut pas être supprimé : il est utilisé par au moins un événement.
    </div>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">Adresse</th>
          <th scope="col">Code postal</th>
          <th scope="col">Ville</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Gymnase municipal</td>
          <td>5 avenue des Sports</td>
          <td>69003</td>
          <td>Lyon</td>
          <td class="actions">
            <a href="lieux.php?modifier=3">Modifier</a>
            <form action="supprimer-lieu.php" method="post">
              <input type="hidden" name="lieu_id" value="3">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>Le Comptoir, bar partenaire</td>
          <td>14 rue de la République</td>
          <td>69002</td>
          <td>Lyon</td>
          <td class="actions">
            <a href="lieux.php?modifier=4">Modifier</a>
            <form action="supprimer-lieu.php" method="post">
              <input type="hidden" name="lieu_id" value="4">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>

    <section aria-labelledby="form-lieu-titre">
      <!-- Titre : « Ajouter un lieu » ou « Modifier le lieu » selon le cas -->
      <h2 id="form-lieu-titre">Ajouter un lieu</h2>
      <form action="lieux.php" method="post" class="form">
        <!-- En modification : <input type="hidden" name="lieu_id" value="3"> -->

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" required>
        </div>

        <div class="form-group">
          <label for="adresse">Adresse</label>
          <input type="text" id="adresse" name="adresse" required>
        </div>

        <div class="form-group">
          <label for="code_postal">Code postal</label>
          <input type="text" id="code_postal" name="code_postal" inputmode="numeric" pattern="[0-9]{5}" required>
        </div>

        <div class="form-group">
          <label for="ville">Ville</label>
          <input type="text" id="ville" name="ville" required>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter</button>
      </form>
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
