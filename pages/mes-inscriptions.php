<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Inscriptions (non annulées) de l'utilisateur aux événements à venir,
// avec la position en liste d'attente le cas échéant
$req = $pdo->prepare(
    'SELECT i.id_inscription, i.statut_inscription, e.id_evenement, e.titre, e.date_debut, l.nom_lieu,
            (SELECT COUNT(*) FROM inscription i2
              WHERE i2.id_evenement = i.id_evenement
                AND i2.statut_inscription = \'liste_attente\'
                AND (i2.date_inscription < i.date_inscription
                     OR (i2.date_inscription = i.date_inscription AND i2.id_inscription <= i.id_inscription))) AS position_attente
     FROM inscription i
     JOIN evenement e ON i.id_evenement = e.id_evenement
     JOIN lieu l ON e.id_lieu = l.id_lieu
     WHERE i.id_utilisateur = :id
       AND i.statut_inscription <> \'annulee\'
       AND e.date_debut > NOW()
     ORDER BY e.date_debut'
);
$req->execute([':id' => $utilisateurConnecte['id_utilisateur']]);
$inscriptions = $req->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mes inscriptions - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-mes-inscriptions">

  <header class="site-header">
    <div class="container header-inner">
      <a href="index.php" class="logo">Asso'Event</a>
      <nav class="nav-main" aria-label="Navigation principale">
        <ul>
          <li><a href="agenda.php">Agenda</a></li>
          <li><a href="mes-inscriptions.php" class="active" aria-current="page">Mes inscriptions</a></li>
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
          <li><a href="mon-compte.php">Mon compte</a></li>
          <li><a href="deconnexion.php">Déconnexion</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="container">

    <h1>Mes inscriptions</h1>
    <p class="subtitle">Vos inscriptions aux événements à venir.</p>

    <?php if (empty($inscriptions)): ?>
      <p class="empty">Vous n'avez aucune inscription à venir. <a href="agenda.php">Voir l'agenda</a></p>
    <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Date</th>
          <th scope="col">Lieu</th>
          <th scope="col">Statut</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($inscriptions as $insc):
            [$libelle, $classe] = badge_inscription($insc['statut_inscription']);
            if ($insc['statut_inscription'] === 'liste_attente') {
                $libelle .= ' - position ' . $insc['position_attente'];
            } ?>
        <tr>
          <td><a href="evenement.php?id=<?= e($insc['id_evenement']) ?>"><?= e($insc['titre']) ?></a></td>
          <td><time datetime="<?= e(date_iso($insc['date_debut'])) ?>"><?= e(date_courte($insc['date_debut'])) ?></time></td>
          <td><?= e($insc['nom_lieu']) ?></td>
          <td><span class="badge <?= e($classe) ?>"><?= e($libelle) ?></span></td>
          <td>
            <form action="annuler-inscription.php" method="post">
              <input type="hidden" name="inscription_id" value="<?= e($insc['id_inscription']) ?>">
              <button type="submit" class="btn">Annuler</button>
            </form>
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
