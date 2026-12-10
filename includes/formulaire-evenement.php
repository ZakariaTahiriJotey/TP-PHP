<?php
// Formulaire d'événement, commun à creer-evenement.php et modifier-evenement.php.
//
// Variables à définir avant l'include :
//   $saisie         valeurs des champs (voir saisie_evenement(), includes/validation.php)
//   $erreurs        erreurs de validation à afficher
//   $categories     catégories proposées (id_categorie, nom_categorie)
//   $lieux          lieux proposés (id_lieu, nom_lieu, capacite_max)
//   $evenement      événement modifié, ou null pour une création
//   $libelleBouton  texte du bouton d'envoi
?>
    <?php if (!empty($erreurs)): ?>
      <div class="alert alert-error" role="alert">
        <ul>
          <?php foreach ($erreurs as $erreur): ?>
            <li><?= e($erreur) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="post" class="form">
      <?= champ_csrf() ?>
      <?php if ($evenement): ?>
        <input type="hidden" name="evenement_id" value="<?= e($evenement['id_evenement']) ?>">
      <?php endif; ?>

      <div class="form-group">
        <label for="titre">Titre</label>
        <input type="text" id="titre" name="titre" maxlength="150" value="<?= e($saisie['titre']) ?>" required>
      </div>

      <div class="form-group">
        <label for="description">Description</label>
        <textarea id="description" name="description" rows="6"><?= e($saisie['description']) ?></textarea>
      </div>

      <div class="form-group">
        <label for="id_categorie">Catégorie</label>
        <select id="id_categorie" name="id_categorie" required>
          <option value="">— Choisir une catégorie —</option>
          <?php foreach ($categories as $categorie): ?>
            <option value="<?= e($categorie['id_categorie']) ?>"<?= $saisie['id_categorie'] === (int) $categorie['id_categorie'] ? ' selected' : '' ?>><?= e($categorie['nom_categorie']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="id_lieu">Lieu</label>
        <select id="id_lieu" name="id_lieu" required>
          <option value="">— Choisir un lieu —</option>
          <?php foreach ($lieux as $lieu): ?>
            <option value="<?= e($lieu['id_lieu']) ?>"<?= $saisie['id_lieu'] === (int) $lieu['id_lieu'] ? ' selected' : '' ?>><?= e($lieu['nom_lieu'] . ' (' . $lieu['capacite_max'] . ' places)') ?></option>
          <?php endforeach; ?>
        </select>
      </div>

      <div class="form-group">
        <label for="date_debut">Date de début</label>
        <input type="date" id="date_debut" name="date_debut" value="<?= e($saisie['date_debut']) ?>" required>
      </div>

      <div class="form-group">
        <label for="heure_debut">Heure de début</label>
        <input type="time" id="heure_debut" name="heure_debut" value="<?= e($saisie['heure_debut']) ?>" required>
      </div>

      <div class="form-group">
        <label for="date_fin">Date de fin</label>
        <input type="date" id="date_fin" name="date_fin" value="<?= e($saisie['date_fin']) ?>" required>
      </div>

      <div class="form-group">
        <label for="heure_fin">Heure de fin</label>
        <input type="time" id="heure_fin" name="heure_fin" value="<?= e($saisie['heure_fin']) ?>" required>
      </div>

      <div class="form-group">
        <label for="prix">Prix (€) - 0 pour un événement gratuit</label>
        <input type="number" id="prix" name="prix" min="0" step="0.01" value="<?= e($saisie['prix']) ?>" required>
      </div>

      <div class="form-group">
        <label for="nb_places">Nombre de places</label>
        <input type="number" id="nb_places" name="nb_places" min="1" value="<?= e($saisie['nb_places']) ?>" required>
      </div>

      <div class="form-group">
        <label>
          <input type="checkbox" name="reserve_majeurs" value="1"<?= $saisie['reserve_majeurs'] ? ' checked' : '' ?>>
          Réservé aux majeurs
        </label>
      </div>

      <?php if (!$evenement): ?>
        <!-- À la création seulement : ensuite, le statut se change depuis « Mes événements » -->
        <div class="form-group">
          <label for="statut">Statut</label>
          <select id="statut" name="statut" required>
            <option value="brouillon"<?= $saisie['statut'] === 'brouillon' ? ' selected' : '' ?>>Brouillon</option>
            <option value="publie"<?= $saisie['statut'] === 'publie' ? ' selected' : '' ?>>Publié</option>
          </select>
        </div>
      <?php endif; ?>

      <button type="submit" class="btn btn-primary"><?= e($libelleBouton) ?></button>
      <a href="mes-evenements.php" class="btn">Annuler</a>
    </form>
