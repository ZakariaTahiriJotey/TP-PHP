<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Connexion - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-connexion">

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
          <li><a href="connexion.php" class="active" aria-current="page">Connexion</a></li>
          <li><a href="inscription.php">Créer un compte</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Connexion</h1>

    <!-- Message d'erreur éventuel -->
    <div class="alert alert-error" role="alert">
      Adresse e-mail ou mot de passe incorrect.
    </div>

    <form action="connexion.php" method="post" class="form">
      <div class="form-group">
        <label for="email">Adresse e-mail</label>
        <input type="email" id="email" name="email" required>
      </div>

      <div class="form-group">
        <label for="mot_de_passe">Mot de passe</label>
        <input type="password" id="mot_de_passe" name="mot_de_passe" required>
      </div>

      <button type="submit" class="btn btn-primary">Se connecter</button>
    </form>

    <p>Pas encore de compte ? <a href="inscription.php">Créer un compte</a></p>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
