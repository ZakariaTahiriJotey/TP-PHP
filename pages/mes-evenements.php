<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Événements organisés par l'utilisateur, avec le nombre d'inscrits par statut
$req = $pdo->prepare(
    'SELECT e.id_evenement, e.titre, e.date_debut, e.statut_evenement,
            SUM(i.statut_inscription = \'confirmee\') AS nb_confirmes,
            SUM(i.statut_inscription = \'liste_attente\') AS nb_attente
     FROM evenement e
     LEFT JOIN inscription i ON i.id_evenement = e.id_evenement
     WHERE e.id_utilisateur = :id
     GROUP BY e.id_evenement, e.titre, e.date_debut, e.statut_evenement
     ORDER BY e.date_debut'
);
$req->execute([':id' => $utilisateurConnecte['id_utilisateur']]);
$evenements = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes événements - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mes-evenements">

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

    <div class="page-head">
      <div>
        <h1>Mes événements</h1>
        <p class="subtitle">Tous vos événements, quel que soit leur statut.</p>
      </div>
      <a href="creer-evenement.php" class="btn btn-primary">Créer un événement</a>
    </div>

    <?php if (empty($evenements)): ?>
      <p class="empty">Vous n'organisez aucun événement pour le moment.</p>
    <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Date</th>
          <th scope="col">Statut</th>
          <th scope="col">Inscrits confirmés</th>
          <th scope="col">En attente</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($evenements as $evt):
            $id = $evt['id_evenement'];
            [$libelle, $classe] = badge_evenement($evt['statut_evenement']); ?>
        <tr>
          <td><a href="evenement.php?id=<?= e($id) ?>"><?= e($evt['titre']) ?></a></td>
          <td><time datetime="<?= e(date_iso($evt['date_debut'])) ?>"><?= e(date_courte($evt['date_debut'])) ?></time></td>
          <td><span class="badge <?= e($classe) ?>"><?= e($libelle) ?></span></td>
          <td><?= e((int) $evt['nb_confirmes']) ?></td>
          <td><?= e((int) $evt['nb_attente']) ?></td>
          <td class="actions">
            <a href="liste-inscrits.php?id=<?= e($id) ?>">Inscrits</a>
            <a href="modifier-evenement.php?id=<?= e($id) ?>">Modifier</a>
            <?php if ($evt['statut_evenement'] === 'publie'): ?>
              <form action="changer-statut-evenement.php" method="post">
                <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                <input type="hidden" name="statut" value="brouillon">
                <button type="submit" class="btn">Repasser en brouillon</button>
              </form>
            <?php elseif ($evt['statut_evenement'] === 'brouillon'): ?>
              <form action="changer-statut-evenement.php" method="post">
                <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                <input type="hidden" name="statut" value="publie">
                <button type="submit" class="btn btn-primary">Publier</button>
              </form>
              <form action="supprimer-evenement.php" method="post">
                <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                <button type="submit" class="btn btn-danger">Supprimer</button>
              </form>
            <?php endif; ?>
          </td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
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
