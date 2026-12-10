<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);
$u = $utilisateurConnecte;
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mon compte - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mon-compte">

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
          <li><a href="utilisateurs.php">Utilisateurs</a></li>
        </ul>
      </nav>
      <nav class="nav-user" aria-label="Navigation utilisateur">
        <ul>
          <?php if ($utilisateurConnecte): ?>
            <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
          <?php endif; ?>
          <li><a href="mon-compte.php" class="active" aria-current="page">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Mon compte</h1>


    <section aria-labelledby="infos-titre">
      <h2 id="infos-titre">Mes informations</h2>
      <form action="mon-compte.php" method="post" class="form">
        <input type="hidden" name="action" value="modifier_infos">

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" value="<?= e($u['nom_utilisateur']) ?>" required>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" value="<?= e($u['prenom']) ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" value="<?= e($u['email']) ?>" required>
        </div>

        <div class="form-group">
          <label for="date_naissance">Date de naissance</label>
          <input type="date" id="date_naissance" name="date_naissance" value="<?= e($u['date_naissance']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </form>
    </section>

    <section aria-labelledby="mdp-titre">
      <h2 id="mdp-titre">Changer de mot de passe</h2>
      <form action="mon-compte.php" method="post" class="form">
        <input type="hidden" name="action" value="changer_mot_de_passe">

        <div class="form-group">
          <label for="mot_de_passe_actuel">Mot de passe actuel</label>
          <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" required>
        </div>

        <div class="form-group">
          <label for="nouveau_mot_de_passe">Nouveau mot de passe</label>
          <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required>
        </div>

        <div class="form-group">
          <label for="nouveau_mot_de_passe_confirmation">Confirmer le nouveau mot de passe</label>
          <input type="password" id="nouveau_mot_de_passe_confirmation" name="nouveau_mot_de_passe_confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
      </form>
    </section>

    <section aria-labelledby="suppression-titre">
      <h2 id="suppression-titre">Supprimer mon compte</h2>
      <p>Cette action est définitive : votre compte et vos inscriptions seront supprimés.</p>
      <form action="mon-compte.php" method="post" class="form">
        <input type="hidden" name="action" value="supprimer_compte">

        <div class="form-group">
          <label for="mot_de_passe_suppression">Mot de passe</label>
          <input type="password" id="mot_de_passe_suppression" name="mot_de_passe" required>
        </div>

        <button type="submit" class="btn btn-danger">Supprimer mon compte</button>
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
