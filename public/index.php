<?php
// public/index.php : point d'entrée unique (configuration + routes)
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';

const DEVISE = '€';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// ---------- Fonctions utilitaires ----------

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function prix(float $p): string { return number_format($p, 2, ',', ' ') . ' ' . DEVISE; }

/** Affiche une vue dans le layout commun (le menu vient de la base). */
function page(string $vue, array $data = []): void
{
    Flight::render($vue, $data, 'content');
    Flight::render('layout', [
        'titre'      => $data['titre'] ?? 'Boutique',
        'menu'       => $data['menu'] ?? '',
        'categories' => categories_toutes(),
    ]);
}

// ---------- Routes publiques ----------

// Étape 0 : accueil
Flight::route('GET /', function () {
    $sections = [];
    foreach (categories_toutes() as $c) {
        $c['produits'] = produits_derniers_par_categorie((int) $c['id']);
        $sections[] = $c;
    }
    page('home', ['titre' => 'Accueil', 'menu' => 'accueil', 'sections' => $sections]);
});

// Étapes 1 et 2 : liste des produits (toute la boutique ou d'une catégorie)
Flight::route('GET /produits', function () {
    $slug = (string) (Flight::request()->query['categorie'] ?? '');
    $cat  = $slug !== '' ? categorie_par_slug($slug) : null;
    $cat_id = $cat ? (int) $cat['id'] : null;

    $total = produits_compter($cat_id);
    $pages = max(1, (int) ceil($total / PRODUITS_PAR_PAGE));
    $p     = min($pages, max(1, (int) (Flight::request()->query['page'] ?? 1)));

    page('produits', [
        'titre'      => $cat ? $cat['nom'] : 'Nos produits',
        'menu'       => $cat ? $cat['slug'] : 'produits',
        'categorie'  => $cat,
        'categories' => categories_toutes(),
        'produits'   => produits_page($p, $cat_id),
        'page'       => $p,
        'pages'      => $pages,
    ]);
});

// ---------- 404 ----------

Flight::map('notFound', function () {
    Flight::response()->status(404);
    page('404', ['titre' => 'Page introuvable', 'menu' => '']);
});

Flight::start();
