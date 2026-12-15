-- sql/schema.sql : création des tables et données de départ
-- Utilisation : sqlite3 data/shop.db < sql/schema.sql  (ou php sql/init.php, voir README)

PRAGMA foreign_keys = ON;

DROP TABLE IF EXISTS produits;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS admins;

CREATE TABLE categories (
    id    INTEGER PRIMARY KEY AUTOINCREMENT,
    nom   TEXT NOT NULL,
    slug  TEXT NOT NULL UNIQUE
);

CREATE TABLE produits (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    nom          TEXT NOT NULL,
    description  TEXT NOT NULL DEFAULT '',
    prix         REAL NOT NULL CHECK (prix >= 0),
    image        TEXT NOT NULL DEFAULT 'assets/images/single-product-01.jpg',
    categorie_id INTEGER NOT NULL REFERENCES categories(id),
    created_at   TEXT NOT NULL DEFAULT (datetime('now'))
);

CREATE TABLE admins (
    id           INTEGER PRIMARY KEY AUTOINCREMENT,
    login        TEXT NOT NULL UNIQUE,
    mot_de_passe TEXT NOT NULL
);

INSERT INTO categories (nom, slug) VALUES
    ('Hommes', 'homme'),
    ('Femmes', 'femme'),
    ('Enfants', 'enfant');

INSERT INTO produits (nom, description, prix, image, categorie_id) VALUES
    ('Chemise classique',  'Chemise en coton, coupe droite, idéale au quotidien.',          29.90, 'assets/images/men-01.jpg',   1),
    ('Veste légère',       'Veste de mi-saison, légère et confortable.',                    59.00, 'assets/images/men-02.jpg',   1),
    ('Pull en laine',      'Pull chaud en laine mélangée, col rond.',                       45.50, 'assets/images/men-03.jpg',   1),
    ('Robe d''été',        'Robe fluide et colorée pour les beaux jours.',                  39.90, 'assets/images/women-01.jpg', 2),
    ('Blouse élégante',    'Blouse légère à manches longues.',                              34.00, 'assets/images/women-02.jpg', 2),
    ('Manteau long',       'Manteau long chaud, finition soignée.',                         89.00, 'assets/images/women-03.jpg', 2),
    ('T-shirt enfant',     'T-shirt doux en coton pour enfant.',                            12.90, 'assets/images/kid-01.jpg',   3),
    ('Ensemble enfant',    'Ensemble deux pièces confortable pour jouer.',                  24.50, 'assets/images/kid-02.jpg',   3),
    ('Doudoune enfant',    'Doudoune chaude et résistante.',                                49.90, 'assets/images/kid-03.jpg',   3),
    ('Sac en cuir',        'Sac à main en cuir véritable.',                                 79.00, 'assets/images/single-product-01.jpg', 2),
    ('Casquette',          'Casquette ajustable unisexe.',                                  14.00, 'assets/images/single-product-02.jpg', 1);

-- Compte backoffice par défaut : admin / admin123  (à changer !)
INSERT INTO admins (login, mot_de_passe) VALUES ('admin', '$2y$10$IS6GtE1JyUMqgDIqs1okv.QSPve0rKvwVK6dkhTMOgRXFmKVuWCuK');
