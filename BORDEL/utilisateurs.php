<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Utilisateurs - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-utilisateurs">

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
          <li><a href="categories.php">Catégories</a></li>
          <li><a href="utilisateurs.php" class="active" aria-current="page">Utilisateurs</a></li>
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

    <h1>Utilisateurs</h1>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Rôle</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>Hugo Dupont</td>
          <td>hugo.dupont@exemple.fr</td>
          <td>
            <form action="changer-role.php" method="post" class="form-inline">
              <input type="hidden" name="utilisateur_id" value="1">
              <label for="role-1" class="visually-hidden">Rôle de Hugo Dupont</label>
              <select id="role-1" name="role">
              <option value="membre">Membre</option>
              <option value="organisateur" selected>Organisateur</option>
              <option value="administrateur">Administrateur</option>
              </select>
              <button type="submit" class="btn">Enregistrer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>Camille Martin</td>
          <td>camille.martin@exemple.fr</td>
          <td>
            <form action="changer-role.php" method="post" class="form-inline">
              <input type="hidden" name="utilisateur_id" value="2">
              <label for="role-2" class="visually-hidden">Rôle de Camille Martin</label>
              <select id="role-2" name="role">
              <option value="membre" selected>Membre</option>
              <option value="organisateur">Organisateur</option>
              <option value="administrateur">Administrateur</option>
              </select>
              <button type="submit" class="btn">Enregistrer</button>
            </form>
          </td>
        </tr>
        <tr>
          <td>Admin Asso</td>
          <td>admin@exemple.fr</td>
          <td>
            <form action="changer-role.php" method="post" class="form-inline">
              <input type="hidden" name="utilisateur_id" value="3">
              <label for="role-3" class="visually-hidden">Rôle de Admin Asso</label>
              <select id="role-3" name="role">
              <option value="membre">Membre</option>
              <option value="organisateur">Organisateur</option>
              <option value="administrateur" selected>Administrateur</option>
              </select>
              <button type="submit" class="btn">Enregistrer</button>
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
