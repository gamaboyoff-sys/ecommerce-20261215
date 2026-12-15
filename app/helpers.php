<?php
// app/helpers.php

/**
 * Rend une page complète : header + contenu + footer injectés dans le layout.
 * Usage : page('home', ['titre' => 'Accueil']);
 */
function page(string $vue, array $donnees = []): void
{
    Flight::render('partials/header', ['categories' => liste_categories()], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}

/**
 * URL publique d'une photo : un fichier envoyé depuis le backoffice est dans
 * public/uploads/, sinon c'est une image du template dans public/assets/images/.
 */
function photo_url(?string $fichier): string
{
    if (!$fichier) {
        return '/assets/images/men-01.jpg';
    }
    if (is_file(__DIR__ . '/../public/uploads/' . $fichier)) {
        return '/uploads/' . rawurlencode($fichier);
    }
    return '/assets/images/' . rawurlencode($fichier);
}

/** Échappe un texte pour l'affichage HTML. */
function e($texte): string
{
    return htmlspecialchars((string) $texte, ENT_QUOTES, 'UTF-8');
}
