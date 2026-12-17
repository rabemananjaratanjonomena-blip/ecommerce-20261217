<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/models/categorie.php';

ini_set('display_errors', '1');
error_reporting(E_ALL);
Flight::set('flight.handle_errors', false);

Flight::set('flight.views.path', __DIR__ . '/../app/views');
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

function page($vue, $donnees = [])
{
    $donnees['categories'] = liste_categories();

    Flight::render('partials/header', $donnees, 'header');
    Flight::render('partials/footer', $donnees, 'footer');
    Flight::render($vue, $donnees, 'contenu');
    Flight::render('layout', $donnees);
}

Flight::route('/', function () {
    $nouveautes = [];
    foreach (liste_categories() as $categorie) {
        $nouveautes[$categorie['id']] = derniers_produits($categorie['id'], 3);
    }
    page('home', ['titre' => 'Accueil', 'nouveautes' => $nouveautes]);
});

Flight::route('/produits', function () {
    page('produits', ['titre' => 'Produits', 'produits' => tous_les_produits(), 'active' => null]);
});

Flight::route('/categorie/@id:[0-9]+', function ($id) {
    $nom = nom_categorie($id);
    if (!$nom) {
        Flight::notFound();
        return;
    }
    page('produits', ['titre' => $nom, 'produits' => produits_par_categorie($id), 'active' => (int) $id]);
});


Flight::route('/produit/@id:[0-9]+', function ($id) {
    $produit = fiche_produit($id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    $autres = produits_similaires($id, $produit['categorie_id'], 3);
    page('fiche', ['titre' => $produit['nom'], 'produit' => $produit, 'autres' => $autres]);
});

Flight::start();