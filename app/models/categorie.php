<?php
// app/models/categorie.php

function liste_categories(): array
{
    return Flight::db()
        ->query('SELECT id, nom FROM categorie ORDER BY id')
        ->fetchAll();
}

/** Retourne une catégorie ou null si elle n'existe pas. */
function categorie_par_id(int $id): ?array
{
    $stmt = Flight::db()->prepare('SELECT id, nom FROM categorie WHERE id = ?');
    $stmt->execute([$id]);
    $ligne = $stmt->fetch();
    return $ligne ?: null;
}
