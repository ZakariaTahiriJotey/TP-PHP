<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
$utilisateurConnecte = exiger_connexion($utilisateurConnecte);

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

// Message laissé par desinscrire.php après une désinscription (affiché une seule fois)
// Message laissé par desinscrire.php (affiché ici plutôt que sous le menu)
$message = lire_message();

$titrePage = 'Mes inscriptions';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Mes inscriptions</h1>
    <p class="subtitle">Vos inscriptions aux événements à venir.</p>

    <?php if ($message): ?>
      <div class="alert alert-<?= e($message['type']) ?>" role="status">
        <?= e($message['texte']) ?>
      </div>
    <?php endif; ?>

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
            <form action="desinscrire.php" method="post">
              <?= champ_csrf() ?>
              <input type="hidden" name="retour" value="mes-inscriptions">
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
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
