<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Événement demandé : evenement.php?id=ID
$idEvenement = (int) ($_GET['id'] ?? 0);

$req = $pdo->prepare(
    'SELECT e.*, l.nom_lieu, l.adresse, l.ville, c.nom_categorie, e.date_debut <= NOW() AS commence,
            u.prenom AS organisateur_prenom, u.nom_utilisateur AS organisateur_nom,
            (SELECT COUNT(*) FROM inscription i
              WHERE i.id_evenement = e.id_evenement AND i.statut_inscription = \'confirmee\') AS nb_inscrits
     FROM evenement e
     JOIN lieu l ON l.id_lieu = e.id_lieu
     JOIN categorie c ON c.id_categorie = e.id_categorie
     JOIN utilisateur u ON u.id_utilisateur = e.id_utilisateur
     WHERE e.id_evenement = :id'
);
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

// Un brouillon n'est visible que par son organisateur et les administrateurs :
// pour les autres, il est traité comme un événement qui n'existe pas.
if ($evenement && $evenement['statut_evenement'] === 'brouillon'
    && !a_role($utilisateurConnecte, 'administrateur')
    && (int) $evenement['id_utilisateur'] !== (int) ($utilisateurConnecte['id_utilisateur'] ?? 0)) {
    $evenement = false;
}

if (!$evenement) {
    http_response_code(404);
}

$placesRestantes = $evenement ? $evenement['nb_places'] - $evenement['nb_inscrits'] : 0;
// Une fois l'événement commencé, on ne peut plus ni s'inscrire ni se désinscrire
$commence = $evenement && $evenement['commence'];

// Situation de l'utilisateur connecté (si une session existe)
$idUtilisateur = $utilisateurConnecte['id_utilisateur'] ?? null;
$inscription = null;
$positionAttente = null;
$estMineur = false;

if ($evenement && $idUtilisateur) {
    $req = $pdo->prepare('SELECT id_inscription, statut_inscription, date_inscription FROM inscription WHERE id_utilisateur = :u AND id_evenement = :e');
    $req->execute([':u' => $idUtilisateur, ':e' => $idEvenement]);
    $inscription = $req->fetch() ?: null;

    if ($inscription && $inscription['statut_inscription'] === 'liste_attente') {
        $req = $pdo->prepare(
            'SELECT COUNT(*) FROM inscription
             WHERE id_evenement = :e AND statut_inscription = \'liste_attente\'
               AND (date_inscription < :d OR (date_inscription = :d2 AND id_inscription <= :i))'
        );
        // Même calcul que mes-inscriptions.php : à date égale, la première inscription enregistrée passe devant
        $req->execute([':e' => $idEvenement, ':d' => $inscription['date_inscription'],
            ':d2' => $inscription['date_inscription'], ':i' => $inscription['id_inscription']]);
        $positionAttente = (int) $req->fetchColumn();
    }

    $req = $pdo->prepare('SELECT TIMESTAMPDIFF(YEAR, date_naissance, :debut) < 18 FROM utilisateur WHERE id_utilisateur = :u');
    $req->execute([':debut' => $evenement['date_debut'], ':u' => $idUtilisateur]);
    $estMineur = (bool) $req->fetchColumn();
}

$titrePage = $evenement ? $evenement['titre'] : 'Événement introuvable';

// Message laissé par sinscrire.php ou desinscrire.php (affiché ici plutôt que sous le menu)
$messageInscription = lire_message();

$pageActive = 'agenda.php'; // page rattachée à l'agenda dans le menu
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <p class="breadcrumb"><a href="agenda.php">← Retour à l'agenda</a></p>

    <?php if ($messageInscription): ?>
      <div class="alert alert-<?= e($messageInscription['type']) ?>" role="status">
        <?= e($messageInscription['texte']) ?>
      </div>
    <?php endif; ?>

    <?php if (!$evenement): ?>
      <h1>Événement introuvable</h1>
      <p class="alert alert-error" role="alert">Cet événement n'existe pas ou a été supprimé.</p>
    <?php else: ?>
    <article class="event-detail">
      <header class="event-detail-head">
        <div class="event-meta">
          <span class="event-category"><?= e($evenement['nom_categorie']) ?></span>
          <?php if ($evenement['reserve_majeurs']): ?>
            <span class="badge badge-age">Réservé aux majeurs</span>
          <?php endif; ?>
          <?php if ($evenement['statut_evenement'] === 'brouillon'): ?>
            <span class="badge badge-draft">Brouillon</span>
          <?php elseif ($evenement['statut_evenement'] === 'annule'): ?>
            <span class="badge badge-full">Annulé</span>
          <?php endif; ?>
        </div>
        <h1><?= e($evenement['titre']) ?></h1>
      </header>

      <dl class="event-facts">
        <dt>Date</dt>
        <dd>
          <time datetime="<?= e(date('Y-m-d\TH:i', strtotime($evenement['date_debut']))) ?>"><?= e(date_fr($evenement['date_debut'])) ?></time>
          <br>jusqu'au <time datetime="<?= e(date('Y-m-d\TH:i', strtotime($evenement['date_fin']))) ?>"><?= e(lcfirst(date_fr($evenement['date_fin']))) ?></time>
        </dd>

        <dt>Lieu</dt>
        <dd>
          <strong><?= e($evenement['nom_lieu']) ?></strong>
          <address>
            <?= e($evenement['adresse']) ?><br>
            <?= e($evenement['ville']) ?>
          </address>
        </dd>

        <dt>Organisateur</dt>
        <dd><?= e($evenement['organisateur_prenom'] . ' ' . $evenement['organisateur_nom']) ?></dd>

        <dt>Prix</dt>
        <dd><?= e(prix_fr($evenement['prix'])) ?></dd>

        <dt>Places</dt>
        <dd>
          <?php if ($placesRestantes > 0): ?>
            <?= e($placesRestantes) ?> place<?= $placesRestantes > 1 ? 's' : '' ?> restante<?= $placesRestantes > 1 ? 's' : '' ?> sur <?= e($evenement['nb_places']) ?>
          <?php else: ?>
            <span class="badge badge-full">Complet</span>
          <?php endif; ?>
        </dd>
      </dl>

      <?php if (!empty($evenement['description'])): ?>
        <section class="event-description">
          <h2>Description</h2>
          <p><?= nl2br(e($evenement['description'])) ?></p>
        </section>
      <?php endif; ?>

      <?php if (a_role($utilisateurConnecte, 'administrateur')
                || (int) $evenement['id_utilisateur'] === (int) ($utilisateurConnecte['id_utilisateur'] ?? 0)): ?>
        <!-- Organisateur de l'événement ou administrateur -->
        <p><a href="liste-inscrits.php?id=<?= e($evenement['id_evenement']) ?>" class="btn">Voir la liste des inscrits</a></p>
      <?php endif; ?>

      <section class="event-registration" aria-labelledby="inscription-titre">
        <h2 id="inscription-titre">Inscription</h2>

        <?php if ($evenement['statut_evenement'] !== 'publie'): ?>
          <p>Les inscriptions ne sont pas ouvertes pour cet événement.</p>

        <?php elseif ($commence): ?>
          <?php if ($inscription && $inscription['statut_inscription'] !== 'annulee'):
              [$libelle, $classe] = badge_inscription($inscription['statut_inscription']); ?>
            <p><span class="badge <?= e($classe) ?>"><?= e($libelle) ?></span></p>
          <?php endif; ?>
          <p>Cet événement a déjà commencé : les inscriptions sont closes.</p>

        <?php elseif (!$idUtilisateur): ?>
          <p>Vous devez être connecté pour vous inscrire.</p>
          <p><a href="connexion.php" class="btn btn-primary">Se connecter</a> <a href="inscription.php" class="btn">Créer un compte</a></p>

        <?php elseif ($inscription && $inscription['statut_inscription'] === 'confirmee'): ?>
          <p><span class="badge badge-ok">Inscription confirmée</span></p>
          <form action="desinscrire.php" method="post">
            <?= champ_csrf() ?>
            <input type="hidden" name="inscription_id" value="<?= e($inscription['id_inscription']) ?>">
            <button type="submit" class="btn">Annuler mon inscription</button>
          </form>

        <?php elseif ($inscription && $inscription['statut_inscription'] === 'liste_attente'): ?>
          <p><span class="badge badge-warning">Liste d'attente – position <?= e($positionAttente) ?></span></p>
          <form action="desinscrire.php" method="post">
            <?= champ_csrf() ?>
            <input type="hidden" name="inscription_id" value="<?= e($inscription['id_inscription']) ?>">
            <button type="submit" class="btn">Annuler mon inscription</button>
          </form>

        <?php elseif ($evenement['reserve_majeurs'] && $estMineur): ?>
          <p class="alert alert-error" role="alert">Cet événement est réservé aux personnes majeures.</p>

        <?php else: ?>
          <?php if ($inscription && $inscription['statut_inscription'] === 'annulee'): ?>
            <p><span class="badge badge-full">Inscription annulée</span></p>
          <?php endif; ?>
          <form action="sinscrire.php" method="post">
            <?= champ_csrf() ?>
            <input type="hidden" name="evenement_id" value="<?= e($evenement['id_evenement']) ?>">
            <?php if ($placesRestantes > 0): ?>
              <button type="submit" class="btn btn-primary">S'inscrire</button>
            <?php else: ?>
              <p>Cet événement est complet. Vous pouvez rejoindre la liste d'attente.</p>
              <button type="submit" class="btn btn-primary">Rejoindre la liste d'attente</button>
            <?php endif; ?>
          </form>
        <?php endif; ?>
      </section>
    </article>
    <?php endif; ?>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
