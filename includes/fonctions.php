<?php
// Fonctions utilitaires communes aux pages.

// Échappe une valeur avant de l'afficher dans le HTML (protection XSS).
function e($valeur): string
{
    return htmlspecialchars((string) $valeur, ENT_QUOTES, 'UTF-8');
}

// Formate une date SQL (DATETIME) en français : « samedi 12 décembre 2026 à 21h00 ».
function date_fr(string $dateSql): string
{
    $jours = ['dimanche', 'lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi', 'samedi'];
    $mois = ['janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet',
             'août', 'septembre', 'octobre', 'novembre', 'décembre'];
    $d = new DateTime($dateSql);
    return ucfirst($jours[(int) $d->format('w')]) . ' ' . $d->format('j') . ' '
        . $mois[(int) $d->format('n') - 1] . ' ' . $d->format('Y')
        . ' à ' . $d->format('H\hi');
}

// Formate un prix : 0 => « Gratuit », 8.00 => « 8 € », 4.50 => « 4,50 € ».
function prix_fr($prix): string
{
    $prix = (float) $prix;
    if ($prix == 0) {
        return 'Gratuit';
    }
    $decimales = floor($prix) == $prix ? 0 : 2;
    return number_format($prix, $decimales, ',', ' ') . ' €';
}

// Formate une date SQL en version courte : « 12 déc. 2026 à 21h00 » (ou « 12 déc. 2026 » sans l'heure).
function date_courte(string $dateSql, bool $avecHeure = true): string
{
    $d = new DateTime($dateSql);
    $texte = $d->format('j') . ' ' . mois_court($d) . ' ' . $d->format('Y');
    return $avecHeure ? $texte . ' à ' . $d->format('H\hi') : $texte;
}

// Abréviation française du mois : « janv. », « févr. », « mai »…
function mois_court(DateTime $d): string
{
    $mois = ['janv.', 'févr.', 'mars', 'avr.', 'mai', 'juin', 'juil.', 'août', 'sept.', 'oct.', 'nov.', 'déc.'];
    return $mois[(int) $d->format('n') - 1];
}

// Valeur pour l'attribut datetime de <time>.
function date_iso(string $dateSql, bool $avecHeure = true): string
{
    return date($avecHeure ? 'Y-m-d\TH:i' : 'Y-m-d', strtotime($dateSql));
}

// Libellé et classe CSS du badge d'un statut d'inscription.
function badge_inscription(string $statut): array
{
    return [
        'confirmee' => ['Confirmée', 'badge-ok'],
        'liste_attente' => ["Liste d'attente", 'badge-warning'],
        'annulee' => ['Annulée', 'badge-full'],
    ][$statut] ?? [$statut, 'badge-draft'];
}

// Libellé et classe CSS du badge d'un statut d'événement.
function badge_evenement(string $statut): array
{
    return [
        'publie' => ['Publié', 'badge-ok'],
        'brouillon' => ['Brouillon', 'badge-draft'],
        'annule' => ['Annulé', 'badge-full'],
    ][$statut] ?? [$statut, 'badge-draft'];
}

// Bloc HTML d'un message (['type' => 'success'|'error', 'texte' => ...]) ; vide si pas de message.
// Utilisé avec lire_message() (includes/session.php) pour les messages « flash ».
function alerte(?array $message): string
{
    if (!$message) {
        return '';
    }
    return '<div class="alert alert-' . e($message['type']) . '" role="status">' . e($message['texte']) . '</div>';
}
