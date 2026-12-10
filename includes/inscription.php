<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Créer un compte - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-inscription">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <li><a href="connexion.php">Connexion</a></li>
          <li><a href="inscription.php" class="active" aria-current="page">Créer un compte</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Créer un compte</h1>

    <!-- Messages d'erreur éventuels -->
    <div class="alert alert-error" role="alert">
      <ul>
        <li>Cette adresse e-mail est déjà utilisée.</li>
      </ul>
    </div>

    <form action="inscription.php" method="post" class="form">
      <div class="form-group">
        <label for="nom">Nom</label>
        <input type="text" id="nom" name="nom" required>
      </div>

      <div class="form-group">
        <label for="prenom">Prénom</label>
        <input type="text" id="prenom" name="prenom" required>
      </div>

      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="date_naissance">Date de naissance</label>
        <input type="date" id="date_naissance" name="date_naissance" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe_confirmation">Confirmer le mot de passe</label>
        <input type="password" id="mot_de_passe_confirmation" name="mot_de_passe_confirmation" required>
      </div>

      <button type="submit" class="btn btn-primary">Créer mon compte</button>
    </form>

    <p>Déjà un compte ? <a href="connexion.php">Se connecter</a></p>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
