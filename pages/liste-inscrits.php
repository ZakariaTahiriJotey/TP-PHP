<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
exiger_connexion($utilisateurConnecte);

$idEvenement = (int) ($_GET['id'] ?? 0);
$req = $pdo->prepare('SELECT id_evenement, titre, date_debut, id_utilisateur FROM evenement WHERE id_evenement = :id');
$req->execute([':id' => $idEvenement]);
$evenement = $req->fetch();

// Seuls l'organisateur de l'événement et les administrateurs voient la liste
$autorise = $evenement && ((int) $evenement['id_utilisateur'] === (int) $utilisateurConnecte['id_utilisateur']
    || $utilisateurConnecte['role'] === 'administrateur');

$groupes = ['confirmee' => [], 'liste_attente' => [], 'annulee' => []];
if ($autorise) {
    $req = $pdo->prepare(
        'SELECT u.nom_utilisateur, u.prenom, u.email, i.statut_inscription, i.date_inscription
         FROM inscription i
         JOIN utilisateur u ON i.id_utilisateur = u.id_utilisateur
         WHERE i.id_evenement = :id
         ORDER BY i.date_inscription, i.id_inscription'
    );
    $req->execute([':id' => $idEvenement]);
    foreach ($req->fetchAll() as $ligne) {
        $groupes[$ligne['statut_inscription']][] = $ligne;
    }
}

$sections = [
    'confirmee' => ['confirmes-titre', 'Inscriptions confirmées'],
    'liste_attente' => ['attente-titre', "Liste d'attente"],
    'annulee' => ['annules-titre', 'Inscriptions annulées'],
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Liste des inscrits - Asso'Event</title>
  <link rel="stylesheet" href="../css/style.css">
</head>
<body class="page-liste-inscrits">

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
    <h1>Liste des inscrits</h1>

    <?php if (!$evenement): ?>
      <p class="alert alert-error" role="alert">Cet événement n'existe pas.</p>
    <?php elseif (!$autorise): ?>
      <p class="alert alert-error" role="alert">Vous n'avez pas accès à la liste des inscrits de cet événement.</p>
    <?php else: ?>
    <p class="subtitle"><?= e($evenement['titre']) ?> · <time datetime="<?= e(date_iso($evenement['date_debut'])) ?>"><?= e(date_courte($evenement['date_debut'])) ?></time></p>

    <?php foreach ($sections as $statut => [$idTitre, $titre]): ?>
    <section aria-labelledby="<?= e($idTitre) ?>">
      <h2 id="<?= e($idTitre) ?>"><?= e($titre) ?> (<?= count($groupes[$statut]) ?>)</h2>
      <?php if (empty($groupes[$statut])): ?>
        <p class="empty">Aucune inscription.</p>
      <?php else: ?>
      <table class="table">
      <thead>
        <tr>
          <th scope="col">N°</th>
          <th scope="col">Nom</th>
          <th scope="col">E-mail</th>
          <th scope="col">Date d'inscription</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($groupes[$statut] as $n => $insc): ?>
        <tr>
          <td><?= $n + 1 ?></td>
          <td><?= e($insc['prenom'] . ' ' . $insc['nom_utilisateur']) ?></td>
          <td><?= e($insc['email']) ?></td>
          <td><time datetime="<?= e(date_iso($insc['date_inscription'])) ?>"><?= e(date_courte($insc['date_inscription'])) ?></time></td>
        </tr>
        <?php endforeach; ?>
      </tbody>
      </table>
      <?php endif; ?>
    </section>
    <?php endforeach; ?>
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
