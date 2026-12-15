<?php
// public/index.php : point d'entrée unique (configuration + routes)
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../app/models/categorie.php';
require __DIR__ . '/../app/models/produit.php';
require __DIR__ . '/../app/models/admin.php';

session_start();

const DEVISE = '€';
const UPLOAD_DIR = __DIR__ . '/uploads';
const UPLOAD_MAX = 2 * 1024 * 1024; // 2 Mo

Flight::set('flight.views.path', __DIR__ . '/../app/views');

Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec('PRAGMA foreign_keys = ON');
});

// ---------- Fonctions utilitaires ----------

function e($v): string { return htmlspecialchars((string) $v, ENT_QUOTES, 'UTF-8'); }

function prix(float $p): string { return number_format($p, 2, ',', ' ') . ' ' . DEVISE; }

function csrf_token(): string
{
    return $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
}

function csrf_champ(): string
{
    return '<input type="hidden" name="csrf" value="' . csrf_token() . '">';
}

function csrf_verifier(): void
{
    $envoye = (string) ($_POST['csrf'] ?? '');
    if (!hash_equals(csrf_token(), $envoye)) {
        Flight::halt(400, 'Requête invalide (jeton CSRF).');
    }
}

function admin_requis(): void
{
    if (empty($_SESSION['admin'])) {
        Flight::redirect('/admin/login');
        exit;
    }
}

/** Affiche une vue dans le layout commun. */
function page(string $vue, array $data = []): void
{
    Flight::render($vue, $data, 'content');
    Flight::render('layout', [
        'titre'   => $data['titre'] ?? 'Boutique',
        'menu'    => $data['menu'] ?? '',
    ]);
}

/** Valide le formulaire produit. Retourne [données, erreurs]. */
function produit_valider(array $src, string $image_actuelle = 'assets/images/single-product-01.jpg'): array
{
    $erreurs = [];
    $d = [
        'nom'          => trim((string) ($src['nom'] ?? '')),
        'description'  => trim((string) ($src['description'] ?? '')),
        'prix'         => str_replace(',', '.', trim((string) ($src['prix'] ?? ''))),
        'categorie_id' => (int) ($src['categorie_id'] ?? 0),
        'image'        => $image_actuelle,
    ];
    if ($d['nom'] === '') $erreurs[] = 'Le nom est obligatoire.';
    if (!is_numeric($d['prix']) || (float) $d['prix'] < 0) $erreurs[] = 'Le prix doit être un nombre positif.';
    $d['prix'] = (float) $d['prix'];
    if (!categorie_existe($d['categorie_id'])) $erreurs[] = 'Catégorie invalide.';

    // Upload facultatif de l'image
    $f = $_FILES['image'] ?? null;
    if ($f && $f['error'] !== UPLOAD_ERR_NO_FILE) {
        if ($f['error'] !== UPLOAD_ERR_OK || $f['size'] > UPLOAD_MAX) {
            $erreurs[] = 'Image refusée (2 Mo maximum).';
        } else {
            $types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
            $mime = (new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
            if (!isset($types[$mime])) {
                $erreurs[] = 'Format d\'image non supporté (jpg, png, webp, gif).';
            } else {
                if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
                $nom = bin2hex(random_bytes(8)) . '.' . $types[$mime];
                if (move_uploaded_file($f['tmp_name'], UPLOAD_DIR . '/' . $nom)) {
                    $d['image'] = 'uploads/' . $nom;
                } else {
                    $erreurs[] = 'Impossible d\'enregistrer l\'image.';
                }
            }
        }
    }
    return [$d, $erreurs];
}

function image_supprimer_si_upload(string $chemin): void
{
    if (str_starts_with($chemin, 'uploads/') && basename($chemin) === substr($chemin, 8)) {
        @unlink(UPLOAD_DIR . '/' . basename($chemin));
    }
}

// ---------- Routes publiques ----------

Flight::route('GET /', function () {
    $sections = [];
    foreach (categories_toutes() as $c) {
        $c['produits'] = produits_derniers_par_categorie((int) $c['id']);
        $sections[] = $c;
    }
    page('home', ['titre' => 'Accueil', 'menu' => 'accueil', 'sections' => $sections]);
});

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

Flight::route('GET /produit/@id:[0-9]+', function ($id) {
    $produit = produit_par_id((int) $id);
    if (!$produit) {
        Flight::notFound();
        return;
    }
    page('fiche', [
        'titre'       => $produit['nom'],
        'menu'        => $produit['categorie_slug'],
        'produit'     => $produit,
        'similaires'  => produits_similaires($produit),
    ]);
});

// ---------- Backoffice ----------

Flight::route('GET /admin/login', function () {
    page('admin/login', ['titre' => 'Connexion', 'menu' => 'admin', 'erreur' => null]);
});

Flight::route('POST /admin/login', function () {
    csrf_verifier();
    $admin = admin_verifier(trim((string) ($_POST['login'] ?? '')), (string) ($_POST['mot_de_passe'] ?? ''));
    if (!$admin) {
        page('admin/login', ['titre' => 'Connexion', 'menu' => 'admin', 'erreur' => 'Identifiants incorrects.']);
        return;
    }
    session_regenerate_id(true);
    $_SESSION['admin'] = $admin['login'];
    Flight::redirect('/admin');
});

Flight::route('POST /admin/logout', function () {
    csrf_verifier();
    $_SESSION = [];
    session_destroy();
    Flight::redirect('/');
});

Flight::route('GET /admin', function () {
    admin_requis();
    page('admin/produits', [
        'titre'    => 'Backoffice',
        'menu'     => 'admin',
        'produits' => produits_page(1, null, 1000),
        'message'  => $_SESSION['flash'] ?? null,
    ]);
    unset($_SESSION['flash']);
});

Flight::route('GET /admin/produits/nouveau', function () {
    admin_requis();
    page('admin/formulaire', [
        'titre' => 'Nouveau produit', 'menu' => 'admin', 'produit' => null,
        'categories' => categories_toutes(), 'erreurs' => [],
        'action' => '/admin/produits',
    ]);
});

Flight::route('POST /admin/produits', function () {
    admin_requis();
    csrf_verifier();
    [$d, $erreurs] = produit_valider($_POST);
    if ($erreurs) {
        page('admin/formulaire', [
            'titre' => 'Nouveau produit', 'menu' => 'admin', 'produit' => $d,
            'categories' => categories_toutes(), 'erreurs' => $erreurs, 'action' => '/admin/produits',
        ]);
        return;
    }
    produit_creer($d);
    $_SESSION['flash'] = 'Produit ajouté.';
    Flight::redirect('/admin');
});

Flight::route('GET /admin/produits/@id:[0-9]+/modifier', function ($id) {
    admin_requis();
    $produit = produit_par_id((int) $id);
    if (!$produit) { Flight::notFound(); return; }
    page('admin/formulaire', [
        'titre' => 'Modifier le produit', 'menu' => 'admin', 'produit' => $produit,
        'categories' => categories_toutes(), 'erreurs' => [],
        'action' => '/admin/produits/' . (int) $id,
    ]);
});

Flight::route('POST /admin/produits/@id:[0-9]+', function ($id) {
    admin_requis();
    csrf_verifier();
    $produit = produit_par_id((int) $id);
    if (!$produit) { Flight::notFound(); return; }
    [$d, $erreurs] = produit_valider($_POST, $produit['image']);
    if ($erreurs) {
        page('admin/formulaire', [
            'titre' => 'Modifier le produit', 'menu' => 'admin', 'produit' => $d + ['id' => $id],
            'categories' => categories_toutes(), 'erreurs' => $erreurs,
            'action' => '/admin/produits/' . (int) $id,
        ]);
        return;
    }
    produit_modifier((int) $id, $d);
    if ($d['image'] !== $produit['image']) {
        image_supprimer_si_upload($produit['image']);
    }
    $_SESSION['flash'] = 'Produit modifié.';
    Flight::redirect('/admin');
});

Flight::route('POST /admin/produits/@id:[0-9]+/supprimer', function ($id) {
    admin_requis();
    csrf_verifier();
    $produit = produit_par_id((int) $id);
    if ($produit) {
        produit_supprimer((int) $id);
        image_supprimer_si_upload($produit['image']);
        $_SESSION['flash'] = 'Produit supprimé.';
    }
    Flight::redirect('/admin');
});

// ---------- 404 ----------

Flight::map('notFound', function () {
    Flight::response()->status(404);
    page('404', ['titre' => 'Page introuvable', 'menu' => '']);
});

Flight::start();
