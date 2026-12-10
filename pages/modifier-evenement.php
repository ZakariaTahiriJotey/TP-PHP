<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Catégories et lieux proposés dans les listes déroulantes
$categories = $pdo->query('SELECT id_categorie, nom_categorie FROM categorie ORDER BY nom_categorie')->fetchAll();
$lieux = $pdo->query('SELECT id_lieu, nom_lieu FROM lieu ORDER BY nom_lieu')->fetchAll();
$erreurs = [];

// Événement à modifier : modifier-evenement.php?id=ID
$idEvenement = (int) ($_GET['id'] ?? $_POST['evenement_id'] ?? 0);
$req = $pdo->prepare('SELECT * FROM evenement WHERE id_evenement = :id');
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

// Seuls l'organisateur de l'événement et les administrateurs peuvent le modifier
$autorise = $evenement && ((int) $evenement['id_utilisateur'] === (int) $utilisateurConnecte['id_utilisateur']
    || $utilisateurConnecte['role'] === 'administrateur');

$valeurs = null;
if ($autorise) {
    $debut = new DateTime($evenement['date_debut']);
    $valeurs = $evenement + [
        'date' => $debut->format('Y-m-d'),
        'heure' => $debut->format('H:i'),
    ];
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Modifier un événement - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-modifier-evenement">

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
          <?php if ($utilisateurConnecte): ?>
            <li><span class="user-name"><?= e($utilisateurConnecte['prenom'] . ' · ' . $utilisateurConnecte['role']) ?></span></li>
          <?php endif; ?>
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <p class="breadcrumb"><a href="mes-evenements.php">← Retour à mes événements</a></p>
    <h1>Modifier un événement</h1>

    <?php if (!$evenement): ?>
      <p class="alert alert-error" role="alert">Cet événement n'existe pas.</p>
    <?php elseif (!$autorise): ?>
      <p class="alert alert-error" role="alert">Vous ne pouvez pas modifier cet événement.</p>
    <?php else: ?>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-error" role="alert">
        <ul>
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form action="modifier-evenement.php" method="post" class="form">
      <input type="hidden" name="evenement_id" value="<?= e($evenement['id_evenement']) ?>">
      <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" value="<?= e($valeurs['titre']) ?>" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"><?= e($valeurs['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="categorie_id">Catégorie</label>
        <select id="categorie_id" name="categorie_id" required>
          <option value="">— Choisir une catégorie —</option>
          <?php foreach ($categories as $categorie): ?>
            <option value="<?= e($categorie['id_categorie']) ?>"<?= (int) $valeurs['id_categorie'] === (int) $categorie['id_categorie'] ? ' selected' : '' ?>><?= e($categorie['nom_categorie']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="lieu_id">Lieu</label>
        <select id="lieu_id" name="lieu_id" required>
          <option value="">— Choisir un lieu —</option>
          <?php foreach ($lieux as $lieu): ?>
            <option value="<?= e($lieu['id_lieu']) ?>"<?= (int) $valeurs['id_lieu'] === (int) $lieu['id_lieu'] ? ' selected' : '' ?>><?= e($lieu['nom_lieu']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="date">Date</label>
        <input type="date" id="date" name="date" value="<?= e($valeurs['date']) ?>" required>
      </div>

      <div class="form-group">
        <label for="heure">Heure</label>
        <input type="time" id="heure" name="heure" value="<?= e($valeurs['heure']) ?>" required>
      </div>

      <div class="form-group">
        <label for="prix">Prix (€) - 0 pour un événement gratuit</label>
        <input type="number" id="prix" name="prix" min="0" step="0.01" value="<?= e($valeurs['prix']) ?>" required>
      </div>

      <div class="form-group">
        <label for="places">Nombre de places</label>
        <input type="number" id="places" name="places" min="1" value="<?= e($valeurs['nb_places']) ?>" required>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="reserve_majeurs" value="1"<?= $valeurs['reserve_majeurs'] ? ' checked' : '' ?>>
          Réservé aux majeurs
        </label>
      </div>

      <div class="form-group">
        <label for="statut">Statut</label>
        <select id="statut" name="statut" required>
          <option value="brouillon"<?= $valeurs['statut_evenement'] === 'brouillon' ? ' selected' : '' ?>>Brouillon</option>
          <option value="publie"<?= $valeurs['statut_evenement'] === 'publie' ? ' selected' : '' ?>>Publié</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
      <a href="mes-evenements.php" class="btn">Annuler</a>
    </form>
    <?php endif; ?>
  </main>

  <footer class="site-footer">
    <div class="container footer-inner">
      <span>Asso'Event - Association des étudiants</span>
      <span>Projet PHP - Bachelor 1</span>
    </div>
  </footer>

</body>
</html>
