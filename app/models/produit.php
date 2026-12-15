<?php
// app/models/produit.php

/** Produits d'une catégorie (requête préparée). */
function produits_par_categorie(int $idCategorie): array
{
    $stmt = Flight::db()->prepare(
        'SELECT id, nom, prix, description, note, photo, categorie_id
         FROM produit
         WHERE categorie_id = ?
         ORDER BY id'
    );
    $stmt->execute([$idCategorie]);
    return $stmt->fetchAll();
}
