<?php
// public/index.php : point d'entrée unique
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/helpers.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $categorie = categorie_par_id((int) $id);
    if (!$categorie) {
        Flight::notFound();
        return;
    }
    $produits = produits_par_categorie((int) $id);
    page('produits', [
        'titre'     => $categorie['nom'],
        'categorie' => $categorie,
        'produits'  => $produits,
    ]);
});

Flight::start();
