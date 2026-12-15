<?php
// app/helpers.php

/**
 * Rend une page complète : header + contenu + footer injectés dans le layout.
 * Usage : page('home', ['titre' => 'Accueil']);
 */
function page(string $vue, array $donnees = []): void
{
    // Étape 1 : on ajoutera ici les catégories pour le menu
    Flight::render('partials/header', [], 'header');
    Flight::render('partials/footer', [], 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', ['titre' => $donnees['titre'] ?? 'Hexashop']);
}
