<?php
// app/models/produit.php : accès aux produits

const PRODUITS_PAR_PAGE = 6;

function produits_derniers_par_categorie(int $categorie_id, int $limite = 8): array
{
    $st = Flight::db()->prepare('SELECT * FROM produits WHERE categorie_id = ? ORDER BY id DESC LIMIT ?');
    $st->bindValue(1, $categorie_id, PDO::PARAM_INT);
    $st->bindValue(2, $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function produits_compter(?int $categorie_id = null): int
{
    if ($categorie_id) {
        $st = Flight::db()->prepare('SELECT COUNT(*) FROM produits WHERE categorie_id = ?');
        $st->execute([$categorie_id]);
    } else {
        $st = Flight::db()->query('SELECT COUNT(*) FROM produits');
    }
    return (int) $st->fetchColumn();
}

function produits_page(int $page, ?int $categorie_id = null, int $par_page = PRODUITS_PAR_PAGE): array
{
    $sql = 'SELECT p.*, c.nom AS categorie FROM produits p JOIN categories c ON c.id = p.categorie_id'
         . ($categorie_id ? ' WHERE p.categorie_id = :cat' : '')
         . ' ORDER BY p.id DESC LIMIT :lim OFFSET :off';
    $st = Flight::db()->prepare($sql);
    if ($categorie_id) {
        $st->bindValue(':cat', $categorie_id, PDO::PARAM_INT);
    }
    $st->bindValue(':lim', $par_page, PDO::PARAM_INT);
    $st->bindValue(':off', max(0, ($page - 1) * $par_page), PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function produit_par_id(int $id): ?array
{
    $st = Flight::db()->prepare(
        'SELECT p.*, c.nom AS categorie, c.slug AS categorie_slug
         FROM produits p JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?'
    );
    $st->execute([$id]);
    return $st->fetch() ?: null;
}

function produits_similaires(array $produit, int $limite = 3): array
{
    $st = Flight::db()->prepare('SELECT * FROM produits WHERE categorie_id = ? AND id != ? ORDER BY id DESC LIMIT ?');
    $st->bindValue(1, $produit['categorie_id'], PDO::PARAM_INT);
    $st->bindValue(2, $produit['id'], PDO::PARAM_INT);
    $st->bindValue(3, $limite, PDO::PARAM_INT);
    $st->execute();
    return $st->fetchAll();
}

function produit_creer(array $d): int
{
    $st = Flight::db()->prepare(
        'INSERT INTO produits (nom, description, prix, image, categorie_id) VALUES (?, ?, ?, ?, ?)'
    );
    $st->execute([$d['nom'], $d['description'], $d['prix'], $d['image'], $d['categorie_id']]);
    return (int) Flight::db()->lastInsertId();
}

function produit_modifier(int $id, array $d): void
{
    $st = Flight::db()->prepare(
        'UPDATE produits SET nom = ?, description = ?, prix = ?, image = ?, categorie_id = ? WHERE id = ?'
    );
    $st->execute([$d['nom'], $d['description'], $d['prix'], $d['image'], $d['categorie_id'], $id]);
}

function produit_supprimer(int $id): void
{
    $st = Flight::db()->prepare('DELETE FROM produits WHERE id = ?');
    $st->execute([$id]);
}
