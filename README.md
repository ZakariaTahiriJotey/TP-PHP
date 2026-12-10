# Asso'Event

Site de gestion des événements d'une association étudiante (projet PHP, Bachelor 1) :
agenda, inscriptions avec liste d'attente, gestion des événements par les organisateurs
et administration (lieux, catégories, utilisateurs, bilan, contrôle des mineurs).

## Installation (WAMP)

1. Placer le dossier dans `C:\wamp64\www\TP_PHP`.
2. Importer `sql/Asso_event.sql` dans MySQL (il crée la base `asso_event` et ses données d'exemple).
3. Vérifier les paramètres de connexion dans `includes/config.php`.
4. Ouvrir <http://localhost/TP_PHP/pages/agenda.php>.

## Rôles

| Rôle | Accès |
|---|---|
| Visiteur | Agenda, fiche des événements publiés, connexion, création de compte |
| Membre | + inscription aux événements, mes inscriptions, historique, mon compte |
| Organisateur | + créer, modifier, publier, annuler ou supprimer ses événements, liste des inscrits |
| Administrateur | + tous les événements, lieux, catégories, utilisateurs, bilan, contrôle |

## Tâches

- [x] Permissions selon le rôle
- [x] Créer un événement
- [x] Empêcher chacun de changer son rôle
- [x] Suppression de compte
- [x] Changement de mot de passe
