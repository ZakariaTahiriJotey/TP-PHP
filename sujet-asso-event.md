# Sujet – Asso'Event

## Le site de billetterie de l'association étudiante

---

### 1. Le contexte

En cours de base de données, votre groupe a conçu et rempli la base d'**Asso'Event**, qui permet à l'association des étudiants de publier ses événements et de gérer les inscriptions.

L'association vous confie maintenant la suite : développer le **site** en PHP, à partir de **votre** base et des requêtes que vous avez déjà écrites dans `requetes.sql`.

---

### 2. Le point de départ

- **Votre base `asso_event`**, créée par vos scripts `creation.sql` et `donnees.sql`. Vous gardez vos noms de tables et de colonnes.
- **Vos requêtes** `requetes.sql` : chacune correspond à une page ou à une fonctionnalité du site. Les valeurs d'exemple (un numéro d'événement, d'utilisateur…) deviennent des paramètres de requêtes préparées. Votre script d'inscription sûre devient une transaction PDO.
- **Les comptes de test** : tous vos utilisateurs ont le mot de passe `Campus2026!`, ce qui vous permet de vous connecter avec n'importe lequel d'entre eux, quel que soit son rôle.

Si vous découvrez une erreur dans votre base en cours de route (une contrainte qui manque, une colonne mal pensée), vous pouvez la corriger. Chaque modification de structure est alors écrite dans un script `modifications.sql`, exécuté après `creation.sql` et `donnees.sql`. Vérifiez aussi que vos événements « à venir » le sont toujours : sinon, décalez leurs dates dans ce même script.

---

### 3. Le cahier des charges

L'association vous a transmis la description suivante.

> **Les visiteurs.** Sans compte, on peut consulter l'agenda des événements publiés à venir et la page détaillée d'un événement. Pour s'inscrire à un événement, il faut être connecté.
>
> **Le compte.** Un visiteur peut créer un compte (nom, prénom, email, date de naissance, mot de passe saisi deux fois) : il devient un simple membre. Il se connecte avec son email et son mot de passe, et se déconnecte quand il le souhaite. Une fois connecté, il peut modifier ses informations, changer son mot de passe (en saisissant l'ancien) et supprimer son compte.
>
> **Les inscriptions.** Depuis la page d'un événement, un membre connecté s'inscrit. S'il reste des places, son inscription est confirmée ; sinon, il est placé en liste d'attente, et le site lui indique sa position. Il retrouve ses inscriptions sur une page « Mes inscriptions », d'où il peut les annuler. Quand une personne confirmée annule, la première personne de la liste d'attente obtient sa place. Un membre qui a annulé peut se réinscrire tant que l'événement n'a pas commencé.
>
> **Les organisateurs.** Un organisateur crée des événements, qui sont d'abord enregistrés en brouillon. Il les modifie, les publie, les annule, et peut supprimer un brouillon. Pour chacun de ses événements, il consulte la liste des inscrits. Il ne peut agir que sur ses propres événements.
>
> **L'administration.** Un administrateur dispose d'un espace réservé : la recette des événements passés, le taux de remplissage par catégorie, et le contrôle des inscriptions de mineurs à des événements réservés aux majeurs. Il gère les lieux et les catégories, et change le rôle des utilisateurs. Il peut consulter la liste des inscrits de n'importe quel événement.

---

### 4. Ce qui est demandé

#### 4.1 Les pages publiques

| Page | Contenu |
|---|---|
| Agenda | Les événements publiés à venir, du plus proche au plus lointain, avec la date, le lieu, la catégorie, le prix (« Gratuit » pour 0) et le nombre de places restantes, ou la mention « Complet ». Un filtre par catégorie |
| Événement | Toutes les informations d'un événement, le lieu avec son adresse complète, l'organisateur, le nombre de places restantes, la mention « Réservé aux majeurs » le cas échéant, et le bouton d'inscription. Un brouillon n'est visible que par son organisateur et par les administrateurs |
| Inscription | La création d'un compte |
| Connexion | La connexion et la déconnexion |

#### 4.2 Les pages des membres connectés

| Page | Contenu |
|---|---|
| S'inscrire | L'action d'inscription, depuis la page d'un événement |
| Mes inscriptions | Les inscriptions à venir de l'utilisateur, avec le lieu, la date, le statut et, pour la liste d'attente, la position. Le bouton d'annulation |
| Historique | Les événements passés auxquels l'utilisateur a participé (inscription confirmée) |
| Mon compte | La modification des informations, le changement de mot de passe et la suppression du compte |

Sur la page d'un événement, un membre connecté voit directement s'il est déjà inscrit, et avec quel statut.

#### 4.3 Les pages des organisateurs

| Page | Contenu |
|---|---|
| Mes événements | Les événements de l'organisateur, tous statuts confondus, avec pour chacun le nombre d'inscrits confirmés et en attente, et les actions possibles |
| Créer un événement | Le formulaire de création, avec la liste des lieux et des catégories |
| Modifier un événement | Le même formulaire, prérempli |
| Liste des inscrits | Les confirmés, puis la liste d'attente, puis les annulés, chaque groupe dans l'ordre d'inscription |

#### 4.4 Les pages de l'administration

| Page | Contenu |
|---|---|
| Bilan | La recette de chaque événement publié passé, de la plus élevée à la plus faible, et le taux de remplissage de chaque catégorie, en pourcentage |
| Contrôle | Les inscriptions non annulées de personnes mineures à la date de l'événement à des événements réservés aux majeurs |
| Lieux | La liste des lieux, l'ajout, la modification et la suppression |
| Catégories | La liste des catégories, l'ajout, le renommage et la suppression |
| Utilisateurs | La liste des utilisateurs avec leur rôle, et le changement de rôle |

#### 4.5 Les règles à faire respecter par le site

Votre base contrôle déjà une partie des règles. Le site doit contrôler les autres, **côté serveur**, et afficher un message clair à l'utilisateur quand une action est refusée.

- **Le compte** : l'email a un format valide et n'est pas déjà utilisé ; la date de naissance est une date valide et passée ; le mot de passe fait au moins 8 caractères et les deux saisies sont identiques ; il est enregistré avec `password_hash()`.
- **L'inscription** :
  - on ne s'inscrit qu'à un événement **publié** et **pas encore commencé** ;
  - un **mineur** à la date de l'événement ne s'inscrit pas à un événement réservé aux majeurs ;
  - on ne s'inscrit qu'**une fois** à un même événement : un membre qui avait annulé est réinscrit en modifiant son inscription existante ;
  - le statut (confirmée ou liste d'attente) est décidé dans une **transaction**, de façon sûre même si deux personnes s'inscrivent au même moment.
- **L'annulation** : on n'annule que sa propre inscription, avant le début de l'événement. L'annulation d'une inscription confirmée et la confirmation de la première personne de la liste d'attente se font dans une **même transaction**.
- **L'événement** :
  - le titre n'est pas vide ; la fin est après le début ; le prix est positif ou nul ; le nombre de places est d'au moins 1 et ne dépasse pas la capacité du lieu ;
  - le nombre de places ne descend pas sous le nombre d'inscriptions déjà confirmées ;
  - seul un brouillon peut être supprimé ; annuler un événement annule aussi toutes ses inscriptions, dans une **même transaction**.
- **Les droits** : seuls les organisateurs créent des événements ; un organisateur n'agit que sur ses propres événements et ne voit que leurs inscrits ; seuls les administrateurs accèdent à l'administration. Modifier un numéro dans l'adresse ne doit jamais donner accès aux données d'un autre utilisateur.
- **L'administration** : deux catégories ne portent pas le même nom ; un lieu ou une catégorie utilisé par un événement ne peut pas être supprimé ; la capacité d'un lieu ne descend pas sous le nombre de places d'un événement qui s'y déroule ; un organisateur qui a des événements ne redevient pas simple membre.

Quand un formulaire est refusé, il est réaffiché avec les messages d'erreur **et** les valeurs déjà saisies.

---

### 5. Consignes techniques

- **Environnement** : WampServer, PHP 8, MySQL 8.
- **Organisation du code** : un fichier de configuration, une connexion PDO unique, des fichiers communs pour l'en-tête et le pied de page. Les requêtes SQL sont regroupées dans des fonctions, dans un ou plusieurs fichiers du dossier `includes/` : **aucune requête SQL dans les pages**.
- **Base de données** : PDO, uniquement des **requêtes préparées** dès qu'une valeur vient de l'utilisateur, et des **transactions** pour l'inscription, l'annulation et toute action qui modifie plusieurs lignes liées.
- **Dates** : les dates saisies sont validées. Les comparaisons avec la date du jour (événement à venir, âge à la date de l'événement) se font de la même façon partout dans le site : choisissez de les faire en SQL ou en PHP, et tenez-vous-y.
- **Sécurité** : toute donnée affichée passe par `htmlspecialchars()` ; les mots de passe sont hachés avec `password_hash()` et vérifiés avec `password_verify()` ; l'identifiant de session est régénéré à la connexion ; les pages protégées vérifient la session et le rôle.
- **Formulaires** : un formulaire qui modifie des données utilise `POST`, puis redirige (POST/Redirect/GET). Les confirmations s'affichent avec des messages flash.
- **Erreurs** : un événement, un lieu ou une catégorie qui n'existe pas affiche une page 404 ; un accès interdit, une page 403. Une erreur SQL attendue (email déjà utilisé, lieu encore utilisé…) donne un message compréhensible, jamais le message brut de MySQL.
- **Mise en page** : une feuille de style simple et lisible suffit. Le travail porte sur le PHP.
- **Git** : un dépôt par groupe, organisé comme vu dans le cours Git. Chaque membre travaille sur ses propres branches et fait ses propres commits.

---

### 6. Pour aller plus loin

Une fois toutes les pages demandées fonctionnelles, le groupe peut améliorer son site.

#### 6.1 Les classes d'accès aux données

Réorganisez l'accès aux données en classes : une classe par table (`UtilisateurRepository`, `EvenementRepository`, `InscriptionRepository`, `LieuRepository`…), qui reçoit l'objet PDO dans son constructeur et contient toutes les requêtes de cette table. Vous pouvez y ajouter une classe `Authentification` pour la session et les droits, et une classe `Validateur` pour les formulaires.

#### 6.2 Le modèle MVC

Réorganisez le site selon le modèle MVC : un point d'entrée unique, des contrôleurs, des vues et un gabarit commun. Cette réorganisation s'appuie sur les classes d'accès aux données. Elle concerne tout le site : décidez-la ensemble, et faites-la sur une branche dédiée.

#### 6.3 Autres améliorations

- **L'export CSV** de la liste des inscrits d'un événement, pour son organisateur.
- **L'affiche d'un événement** : l'organisateur envoie une image, affichée sur l'agenda et sur la page de l'événement. Cette amélioration demande une colonne de plus, dans `modifications.sql`.
- **La protection CSRF** sur tous les formulaires.

---

### 7. Organisation du groupe

L'organisation du code (arborescence, fichiers communs, connexion, fonctions d'authentification) se met en place **ensemble**, au début : toutes les pages en dépendent.

Ensuite, une répartition possible :

| Membre | Responsabilité |
|---|---|
| 1 | Inscription, connexion, mon compte, contrôle des droits |
| 2 | Agenda, page d'un événement |
| 3 | Inscription à un événement, annulation, mes inscriptions, historique |
| 4 | Espace organisateur : création, modification, publication, annulation, liste des inscrits |
| 5 (groupe de 5) | Administration : bilan, contrôle, lieux, catégories, utilisateurs |

Dans un groupe de 4, l'administration est répartie entre tous. Les membres 2, 3 et 4 se mettent d'accord tôt sur le calcul des places restantes, qu'ils utilisent tous les trois. Chaque membre écrit les fonctions d'accès aux données de ses pages.

---

### 8. Le rendu

Le dépôt Git du groupe, contenant :

- le code du site ;
- un dossier `sql/` avec `creation.sql`, `donnees.sql` et, si besoin, `modifications.sql` ;
- un fichier `README.md` qui indique comment installer le site (où placer le dossier, quels scripts exécuter, quel fichier de configuration adapter), donne trois comptes de test (un membre, un organisateur et un administrateur) et précise les améliorations réalisées, le cas échéant.
