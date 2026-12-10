<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
// Page réservée aux organisateurs et administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'organisateur', 'administrateur');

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

$titrePage = 'Mes événements';
require_once __DIR__ . '/../includes/header.php';
?>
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
            <?php if ($evt['statut_evenement'] !== 'annule'): ?>
              <a href="modifier-evenement.php?id=<?= e($id) ?>">Modifier</a>
            <?php endif; ?>
            <?php if ($evt['statut_evenement'] === 'publie'): ?>
              <?php if ((int) $evt['nb_confirmes'] + (int) $evt['nb_attente'] === 0): ?>
                <form action="changer-statut-evenement.php" method="post">
                  <?= champ_csrf() ?>
                  <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                  <input type="hidden" name="statut" value="brouillon">
                  <button type="submit" class="btn">Repasser en brouillon</button>
                </form>
              <?php endif; ?>
              <form action="changer-statut-evenement.php" method="post"
                    onsubmit="return confirm('Annuler cet événement ? Toutes ses inscriptions seront annulées.');">
                <?= champ_csrf() ?>
                <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                <input type="hidden" name="statut" value="annule">
                <button type="submit" class="btn btn-danger">Annuler l'événement</button>
              </form>
            <?php elseif ($evt['statut_evenement'] === 'brouillon'): ?>
              <form action="changer-statut-evenement.php" method="post">
                <?= champ_csrf() ?>
                <input type="hidden" name="evenement_id" value="<?= e($id) ?>">
                <input type="hidden" name="statut" value="publie">
                <button type="submit" class="btn btn-primary">Publier</button>
              </form>
              <form action="supprimer-evenement.php" method="post"
                    onsubmit="return confirm('Supprimer définitivement ce brouillon ?');">
                <?= champ_csrf() ?>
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
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
