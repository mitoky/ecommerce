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
