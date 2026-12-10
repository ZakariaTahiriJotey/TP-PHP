<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';

// Page réservée aux administrateurs
$utilisateurConnecte = exiger_role($utilisateurConnecte, 'administrateur');

$message = '';
$typeMessage = 'error';
// Valeurs du formulaire (vides pour un ajout)
$saisie = ['nom_lieu' => '', 'adresse' => '', 'ville' => '', 'capacite_max' => ''];
$idModifie = 0; // lieu en cours de modification (0 = ajout)

// Renvoie le lieu demandé, ou affiche une page 404 s'il n'existe pas.
function lieu_ou_404(PDO $pdo, ?array $utilisateur, int $id): array
{
    $req = $pdo->prepare('SELECT id_lieu, nom_lieu, adresse, ville, capacite_max FROM lieu WHERE id_lieu = :id');
    $req->execute([':id' => $id]);
    $lieu = $req->fetch();
    if (!$lieu) {
        afficher_erreur($utilisateur, 404, 'Lieu introuvable', "Ce lieu n'existe pas.");
    }
    return $lieu;
}

// Traitement des formulaires (ajout, modification, suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $action = $_POST['action'] ?? 'enregistrer';
    $id = (int) ($_POST['lieu_id'] ?? 0);
    if ($id > 0) {
        lieu_ou_404($pdo, $utilisateurConnecte, $id);
    }

    if ($action === 'supprimer') {
        try {
            $req = $pdo->prepare('DELETE FROM lieu WHERE id_lieu = :id');
            $req->execute([':id' => $id]);
            definir_message('success', 'Le lieu a été supprimé.');
        } catch (PDOException $ex) {
            // 23000 : clé étrangère (ON DELETE RESTRICT), le lieu est encore utilisé
            definir_message('error', $ex->getCode() === '23000'
                ? 'Ce lieu ne peut pas être supprimé : il est utilisé par au moins un événement.'
                : 'Une erreur est survenue, merci de réessayer.');
        }
        header('Location: lieux.php');
        exit;
    }

    // Ajout ou modification : en cas d'erreur, le formulaire est réaffiché avec la saisie
    foreach (array_keys($saisie) as $champ) {
        $saisie[$champ] = trim((string) ($_POST[$champ] ?? ''));
    }
    $idModifie = $id;
    $capacite = filter_var($saisie['capacite_max'], FILTER_VALIDATE_INT);

    // Plus grand nombre de places d'un événement non terminé dans ce lieu : la capacité ne peut pas descendre en dessous
    $placesMax = 0;
    if ($id > 0) {
        $req = $pdo->prepare("SELECT COALESCE(MAX(nb_places), 0) FROM evenement
                              WHERE id_lieu = :id AND statut_evenement <> 'annule' AND date_fin > NOW()");
        $req->execute([':id' => $id]);
        $placesMax = (int) $req->fetchColumn();
    }

    if ($saisie['nom_lieu'] === '' || $saisie['adresse'] === '' || $saisie['ville'] === '' || $capacite === false || $capacite < 1) {
        $message = 'Tous les champs sont obligatoires et la capacité doit être un entier supérieur à 0.';
    } elseif (mb_strlen($saisie['nom_lieu']) > 100 || mb_strlen($saisie['adresse']) > 255 || mb_strlen($saisie['ville']) > 100) {
        $message = 'Le nom et la ville sont limités à 100 caractères, l\'adresse à 255.';
    } elseif ($capacite < $placesMax) {
        $message = "La capacité ne peut pas être inférieure à $placesMax : un événement à venir dans ce lieu propose autant de places.";
    } else {
        $donnees = [':nom' => $saisie['nom_lieu'], ':adresse' => $saisie['adresse'], ':ville' => $saisie['ville'], ':capacite' => $capacite];
        try {
            if ($id > 0) {
                $req = $pdo->prepare('UPDATE lieu SET nom_lieu = :nom, adresse = :adresse, ville = :ville, capacite_max = :capacite WHERE id_lieu = :id');
                $req->execute($donnees + [':id' => $id]);
                definir_message('success', 'Le lieu a été modifié.');
            } else {
                $req = $pdo->prepare('INSERT INTO lieu (nom_lieu, adresse, ville, capacite_max) VALUES (:nom, :adresse, :ville, :capacite)');
                $req->execute($donnees);
                definir_message('success', 'Le lieu a été ajouté.');
            }
            header('Location: lieux.php');
            exit;
        } catch (PDOException $ex) {
            error_log('Erreur lieu : ' . $ex->getMessage());
            $message = 'Une erreur est survenue, merci de réessayer.';
        }
    }
} elseif (isset($_GET['modifier'])) {
    // Lieu en cours de modification (lieux.php?modifier=ID) : formulaire prérempli
    $lieu = lieu_ou_404($pdo, $utilisateurConnecte, (int) $_GET['modifier']);
    $idModifie = (int) $lieu['id_lieu'];
    $saisie = array_intersect_key($lieu, $saisie);
}

$lieux = $pdo->query('SELECT id_lieu, nom_lieu, adresse, ville, capacite_max FROM lieu ORDER BY nom_lieu')->fetchAll();

$titrePage = 'Lieux';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Lieux</h1>

    <?php if ($message !== ''): ?>
      <div class="alert alert-<?= e($typeMessage) ?>" role="alert">
        <?= e($message) ?>
      </div>
    <?php endif; ?>

    <table class="table">
      <thead>
        <tr>
          <th scope="col">Nom</th>
          <th scope="col">Adresse</th>
          <th scope="col">Ville</th>
          <th scope="col">Capacité</th>
          <th scope="col">Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($lieux as $lieu): ?>
          <tr>
            <td><?= e($lieu['nom_lieu']) ?></td>
            <td><?= e($lieu['adresse']) ?></td>
            <td><?= e($lieu['ville']) ?></td>
            <td><?= e($lieu['capacite_max']) ?></td>
            <td class="actions">
              <a href="lieux.php?modifier=<?= e($lieu['id_lieu']) ?>">Modifier</a>
              <form action="lieux.php" method="post">
                <?= champ_csrf() ?>
                <input type="hidden" name="action" value="supprimer">
                <input type="hidden" name="lieu_id" value="<?= e($lieu['id_lieu']) ?>">
                <button type="submit" class="btn btn-danger">Supprimer</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (empty($lieux)): ?>
          <tr><td colspan="5">Aucun lieu pour le moment.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <section aria-labelledby="form-lieu-titre">
      <h2 id="form-lieu-titre"><?= $idModifie ? 'Modifier le lieu' : 'Ajouter un lieu' ?></h2>
      <form action="lieux.php" method="post" class="form">
        <?= champ_csrf() ?>
        <?php if ($idModifie): ?>
          <input type="hidden" name="lieu_id" value="<?= e($idModifie) ?>">
        <?php endif; ?>

        <div class="form-group">
          <label for="nom_lieu">Nom</label>
          <input type="text" id="nom_lieu" name="nom_lieu" maxlength="100" value="<?= e($saisie['nom_lieu']) ?>" required>
        </div>

        <div class="form-group">
          <label for="adresse">Adresse</label>
          <input type="text" id="adresse" name="adresse" maxlength="255" value="<?= e($saisie['adresse']) ?>" required>
        </div>

        <div class="form-group">
          <label for="ville">Ville</label>
          <input type="text" id="ville" name="ville" maxlength="100" value="<?= e($saisie['ville']) ?>" required>
        </div>

        <div class="form-group">
          <label for="capacite_max">Capacité maximale</label>
          <input type="number" id="capacite_max" name="capacite_max" min="1" value="<?= e($saisie['capacite_max']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary"><?= $idModifie ? 'Enregistrer' : 'Ajouter' ?></button>
        <?php if ($idModifie): ?>
          <a href="lieux.php" class="btn">Annuler</a>
        <?php endif; ?>
      </form>
    </section>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
