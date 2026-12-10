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
