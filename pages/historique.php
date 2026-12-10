<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

// Événements passés auxquels l'utilisateur était inscrit (inscription confirmée)
$req = $pdo->prepare(
    'SELECT e.id_evenement, e.titre, e.date_debut, c.nom_categorie, l.nom_lieu
     FROM inscription i
     JOIN evenement e ON i.id_evenement = e.id_evenement
     JOIN categorie c ON e.id_categorie = c.id_categorie
     JOIN lieu l ON e.id_lieu = l.id_lieu
     WHERE i.id_utilisateur = :id
       AND i.statut_inscription = \'confirmee\'
       AND e.statut_evenement = \'publie\'
       AND e.date_fin < NOW()
     ORDER BY e.date_debut DESC'
);
$req->execute([':id' => $utilisateurConnecte['id_utilisateur']]);
$evenements = $req->fetchAll();
// Paramètres du header commun.
$titre = 'Historique';
$classePage = 'page-historique';
$page = 'historique';

require_once __DIR__ . '/../includes/header.php';
?>

  <main class="container">

    <h1>Historique</h1>
    <p class="subtitle">Les événements passés auxquels vous avez participé.</p>

    <?php if (empty($evenements)): ?>
      <p class="empty">Vous n'avez participé à aucun événement pour le moment.</p>
    <?php else: ?>
    <table class="table">
      <thead>
        <tr>
          <th scope="col">Événement</th>
          <th scope="col">Catégorie</th>
          <th scope="col">Date</th>
          <th scope="col">Lieu</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($evenements as $evt): ?>
        <tr>
          <td><a href="evenement.php?id=<?= e($evt['id_evenement']) ?>"><?= e($evt['titre']) ?></a></td>
          <td><?= e($evt['nom_categorie']) ?></td>
          <td><time datetime="<?= e(date_iso($evt['date_debut'])) ?>"><?= e(date_courte($evt['date_debut'])) ?></time></td>
          <td><?= e($evt['nom_lieu']) ?></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <?php endif; ?>
  </main>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
