<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Catégories - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-categories">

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
          <li><a href="lieux.php">Lieux</a></li>
          <li><a href="categories.php" class="active" aria-current="page">Catégories</a></li>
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

    <h1>Catégories</h1>

    <!-- Message de confirmation / d'erreur éventuel (ex. : suppression impossible si la catégorie est utilisée) -->
    <div class="alert alert-error" role="alert">
      Cette catégorie ne peut pas être supprimée : elle est utilisée par au moins un événement.
    </div>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">Supprimer</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>
            <form action="categories.php" method="post" class="form-inline">
              <input type="hidden" name="action" value="renommer">
              <input type="hidden" name="categorie_id" value="1">
              <label for="categorie-1" class="visually-hidden">Nom de la catégorie</label>
              <input type="text" id="categorie-1" name="nom" value="Conférence" required>
              <button type="submit" class="btn">Renommer</button>
            </form>
          </td>
          <td>
            <form action="categories.php" method="post">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="categorie_id" value="1">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>
            <form action="categories.php" method="post" class="form-inline">
              <input type="hidden" name="action" value="renommer">
              <input type="hidden" name="categorie_id" value="2">
              <label for="categorie-2" class="visually-hidden">Nom de la catégorie</label>
              <input type="text" id="categorie-2" name="nom" value="Culture" required>
              <button type="submit" class="btn">Renommer</button>
            </form>
          </td>
          <td>
            <form action="categories.php" method="post">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="categorie_id" value="2">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>
            <form action="categories.php" method="post" class="form-inline">
              <input type="hidden" name="action" value="renommer">
              <input type="hidden" name="categorie_id" value="3">
              <label for="categorie-3" class="visually-hidden">Nom de la catégorie</label>
              <input type="text" id="categorie-3" name="nom" value="Soirée" required>
              <button type="submit" class="btn">Renommer</button>
            </form>
          </td>
          <td>
            <form action="categories.php" method="post">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="categorie_id" value="3">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>
            <form action="categories.php" method="post" class="form-inline">
              <input type="hidden" name="action" value="renommer">
              <input type="hidden" name="categorie_id" value="4">
              <label for="categorie-4" class="visually-hidden">Nom de la catégorie</label>
              <input type="text" id="categorie-4" name="nom" value="Sortie" required>
              <button type="submit" class="btn">Renommer</button>
            </form>
          </td>
          <td>
            <form action="categories.php" method="post">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="categorie_id" value="4">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>
            <form action="categories.php" method="post" class="form-inline">
              <input type="hidden" name="action" value="renommer">
              <input type="hidden" name="categorie_id" value="5">
              <label for="categorie-5" class="visually-hidden">Nom de la catégorie</label>
              <input type="text" id="categorie-5" name="nom" value="Sport" required>
              <button type="submit" class="btn">Renommer</button>
            </form>
          </td>
          <td>
            <form action="categories.php" method="post">
              <input type="hidden" name="action" value="supprimer">
              <input type="hidden" name="categorie_id" value="5">
              <button type="submit" class="btn btn-danger">Supprimer</button>
            </form>
          </td>
        </tr>
      </tbody>
    </table>

    <section aria-labelledby="ajout-categorie-titre">
      <h2 id="ajout-categorie-titre">Ajouter une catégorie</h2>
      <form action="categories.php" method="post" class="form">
        <input type="hidden" name="action" value="ajouter">

        <div class="form-group">
          <label for="nouvelle-categorie">Nom</label>
          <input type="text" id="nouvelle-categorie" name="nom" required>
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
