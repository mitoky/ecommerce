<?php
// app/models/categorie.php : accès aux catégories

function categories_toutes(): array
{
    return Flight::db()->query('SELECT * FROM categories ORDER BY id')->fetchAll();
}

function categorie_par_slug(string $slug): ?array
{
    $st = Flight::db()->prepare('SELECT * FROM categories WHERE slug = ?');
    $st->execute([$slug]);
    return $st->fetch() ?: null;
}

function categorie_existe(int $id): bool
{
    $st = Flight::db()->prepare('SELECT 1 FROM categories WHERE id = ?');
    $st->execute([$id]);
    return (bool) $st->fetchColumn();
}
