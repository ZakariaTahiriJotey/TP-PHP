<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/fonctions.php';
require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/validation.php';
$utilisateurConnecte = exiger_connexion($utilisateurConnecte);
$idUtilisateur = (int) $utilisateurConnecte['id_utilisateur'];

// Valeurs affichées dans « Mes informations » (remplacées par la saisie en cas d'erreur)
$saisie = [
    'nom' => $utilisateurConnecte['nom_utilisateur'],
    'prenom' => $utilisateurConnecte['prenom'],
    'email' => $utilisateurConnecte['email'],
    'date_naissance' => $utilisateurConnecte['date_naissance'],
];
// Erreurs de chaque formulaire, affichées au-dessus de celui-ci
$erreurs = ['modifier_infos' => [], 'changer_mot_de_passe' => [], 'supprimer_compte' => []];

// Vérifie le mot de passe actuel de l'utilisateur connecté.
function mot_de_passe_correct(PDO $pdo, int $idUtilisateur, string $motDePasse): bool
{
    $req = $pdo->prepare('SELECT mot_de_passe FROM utilisateur WHERE id_utilisateur = :id');
    $req->execute([':id' => $idUtilisateur]);
    return password_verify($motDePasse, (string) $req->fetchColumn());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    exiger_csrf($utilisateurConnecte);
    $action = $_POST['action'] ?? '';

    if ($action === 'modifier_infos') {
        foreach ($saisie as $champ => $valeur) {
            $saisie[$champ] = trim((string) ($_POST[$champ] ?? ''));
        }
        $erreurs[$action] = valider_identite($pdo, $saisie, $idUtilisateur);

        // Une personne inscrite à un événement réservé aux majeurs ne peut pas devenir mineure
        if (!$erreurs[$action] && $saisie['date_naissance'] !== $utilisateurConnecte['date_naissance']) {
            $req = $pdo->prepare(
                "SELECT COUNT(*) FROM inscription i JOIN evenement e ON e.id_evenement = i.id_evenement
                 WHERE i.id_utilisateur = :id AND i.statut_inscription <> 'annulee'
                   AND e.reserve_majeurs = 1 AND e.date_debut > NOW()
                   AND :naissance > DATE_SUB(DATE(e.date_debut), INTERVAL 18 YEAR)"
            );
            $req->execute([':id' => $idUtilisateur, ':naissance' => $saisie['date_naissance']]);
            if ($req->fetchColumn() > 0) {
                $erreurs[$action][] = 'Avec cette date de naissance, vous seriez mineur à un événement réservé aux majeurs '
                    . 'auquel vous êtes inscrit. Annulez d\'abord cette inscription.';
            }
        }

        if (!$erreurs[$action]) {
            $req = $pdo->prepare(
                'UPDATE utilisateur SET nom_utilisateur = :nom, prenom = :prenom, email = :email, date_naissance = :naissance
                 WHERE id_utilisateur = :id'
            );
            $req->execute([
                ':nom' => $saisie['nom'], ':prenom' => $saisie['prenom'], ':email' => $saisie['email'],
                ':naissance' => $saisie['date_naissance'], ':id' => $idUtilisateur,
            ]);
            definir_message('success', 'Vos informations ont été mises à jour.');
            header('Location: mon-compte.php');
            exit;
        }
    } elseif ($action === 'changer_mot_de_passe') {
        $nouveau = (string) ($_POST['nouveau_mot_de_passe'] ?? '');
        if (!mot_de_passe_correct($pdo, $idUtilisateur, (string) ($_POST['mot_de_passe_actuel'] ?? ''))) {
            $erreurs[$action][] = 'Le mot de passe actuel est incorrect.';
        }
        $erreurs[$action] = array_merge(
            $erreurs[$action],
            valider_mot_de_passe($nouveau, (string) ($_POST['nouveau_mot_de_passe_confirmation'] ?? ''))
        );

        if (!$erreurs[$action]) {
            $req = $pdo->prepare('UPDATE utilisateur SET mot_de_passe = :mdp WHERE id_utilisateur = :id');
            $req->execute([':mdp' => password_hash($nouveau, PASSWORD_DEFAULT), ':id' => $idUtilisateur]);
            session_regenerate_id(true);
            definir_message('success', 'Votre mot de passe a été changé.');
            header('Location: mon-compte.php');
            exit;
        }
    } elseif ($action === 'supprimer_compte') {
        if (!mot_de_passe_correct($pdo, $idUtilisateur, (string) ($_POST['mot_de_passe'] ?? ''))) {
            $erreurs[$action][] = 'Le mot de passe est incorrect.';
        }

        // Un organisateur garde son compte tant qu'il a des événements (clé étrangère RESTRICT)
        $req = $pdo->prepare('SELECT COUNT(*) FROM evenement WHERE id_utilisateur = :id');
        $req->execute([':id' => $idUtilisateur]);
        if ($req->fetchColumn() > 0) {
            $erreurs[$action][] = 'Vous organisez des événements : supprimez-les ou demandez à un administrateur '
                . 'de les confier à quelqu\'un d\'autre avant de supprimer votre compte.';
        }

        // Le site doit garder au moins un administrateur
        if (a_role($utilisateurConnecte, 'administrateur')
            && (int) $pdo->query("SELECT COUNT(*) FROM utilisateur WHERE role = 'administrateur'")->fetchColumn() <= 1) {
            $erreurs[$action][] = 'Vous êtes le seul administrateur : nommez-en un autre avant de supprimer votre compte.';
        }

        if (!$erreurs[$action]) {
            $pdo->beginTransaction();
            // Événements à venir où l'utilisateur avait une place confirmée : elle sera libérée
            $req = $pdo->prepare(
                "SELECT e.id_evenement FROM inscription i JOIN evenement e ON e.id_evenement = i.id_evenement
                 WHERE i.id_utilisateur = :id AND i.statut_inscription = 'confirmee' AND e.date_debut > NOW()
                 FOR UPDATE"
            );
            $req->execute([':id' => $idUtilisateur]);
            $evenementsLiberes = $req->fetchAll(PDO::FETCH_COLUMN);

            // Les inscriptions de l'utilisateur sont supprimées avec lui (ON DELETE CASCADE)
            $req = $pdo->prepare('DELETE FROM utilisateur WHERE id_utilisateur = :id');
            $req->execute([':id' => $idUtilisateur]);
            foreach ($evenementsLiberes as $idEvenement) {
                promouvoir_liste_attente($pdo, (int) $idEvenement);
            }
            $pdo->commit();

            fermer_session();
            session_start(); // nouvelle session vide, juste pour le message de confirmation
            definir_message('success', 'Votre compte a été supprimé.');
            header('Location: agenda.php');
            exit;
        }
    }
}

// Affiche les erreurs d'un des formulaires de la page.
function afficher_erreurs(array $liste): void
{
    if (!$liste) {
        return;
    }
    echo '<div class="alert alert-error" role="alert"><ul>';
    foreach ($liste as $erreur) {
        echo '<li>' . e($erreur) . '</li>';
    }
    echo '</ul></div>';
}

$titrePage = 'Mon compte';
require_once __DIR__ . '/../includes/header.php';
?>
  <main class="container">

    <h1>Mon compte</h1>

    <section aria-labelledby="infos-titre">
      <h2 id="infos-titre">Mes informations</h2>
      <?php afficher_erreurs($erreurs['modifier_infos']); ?>
      <form action="mon-compte.php" method="post" class="form">
        <?= champ_csrf() ?>
        <input type="hidden" name="action" value="modifier_infos">

        <div class="form-group">
          <label for="nom">Nom</label>
          <input type="text" id="nom" name="nom" maxlength="50" value="<?= e($saisie['nom']) ?>" required>
        </div>

        <div class="form-group">
          <label for="prenom">Prénom</label>
          <input type="text" id="prenom" name="prenom" maxlength="50" value="<?= e($saisie['prenom']) ?>" required>
        </div>

        <div class="form-group">
          <label for="email">Adresse e-mail</label>
          <input type="email" id="email" name="email" maxlength="255" value="<?= e($saisie['email']) ?>" required>
        </div>

        <div class="form-group">
          <label for="date_naissance">Date de naissance</label>
          <input type="date" id="date_naissance" name="date_naissance" value="<?= e($saisie['date_naissance']) ?>" required>
        </div>

        <button type="submit" class="btn btn-primary">Enregistrer</button>
      </form>
    </section>

    <section aria-labelledby="mdp-titre">
      <h2 id="mdp-titre">Changer de mot de passe</h2>
      <?php afficher_erreurs($erreurs['changer_mot_de_passe']); ?>
      <form action="mon-compte.php" method="post" class="form">
        <?= champ_csrf() ?>
        <input type="hidden" name="action" value="changer_mot_de_passe">

        <div class="form-group">
          <label for="mot_de_passe_actuel">Mot de passe actuel</label>
          <input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" autocomplete="current-password" required>
        </div>

        <div class="form-group">
          <label for="nouveau_mot_de_passe">Nouveau mot de passe (8 caractères minimum)</label>
          <input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" minlength="8" autocomplete="new-password" required>
        </div>

        <div class="form-group">
          <label for="nouveau_mot_de_passe_confirmation">Confirmer le nouveau mot de passe</label>
          <input type="password" id="nouveau_mot_de_passe_confirmation" name="nouveau_mot_de_passe_confirmation" minlength="8" autocomplete="new-password" required>
        </div>

        <button type="submit" class="btn btn-primary">Changer le mot de passe</button>
      </form>
    </section>

    <section aria-labelledby="suppression-titre">
      <h2 id="suppression-titre">Supprimer mon compte</h2>
      <p>Cette action est définitive : votre compte et vos inscriptions seront supprimés.</p>
      <?php afficher_erreurs($erreurs['supprimer_compte']); ?>
      <form action="mon-compte.php" method="post" class="form"
            onsubmit="return confirm('Supprimer définitivement votre compte ?');">
        <?= champ_csrf() ?>
        <input type="hidden" name="action" value="supprimer_compte">

        <div class="form-group">
          <label for="mot_de_passe_suppression">Mot de passe</label>
          <input type="password" id="mot_de_passe_suppression" name="mot_de_passe" autocomplete="current-password" required>
        </div>

        <button type="submit" class="btn btn-danger">Supprimer mon compte</button>
      </form>
    </section>
  </main>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
