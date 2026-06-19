-- base wakdo_table - jonathan (bloc 2)
-- a importer : mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS wakdo_table
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE wakdo_table;

-- comptes du staff (3 roles)
CREATE TABLE IF NOT EXISTS servant (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    alias     VARCHAR(60) NOT NULL UNIQUE,
    secret    VARCHAR(255) NOT NULL,
    poste     ENUM('admin','cuisine','comptoir') NOT NULL,
    cree_le   DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- carte (les recettes)
CREATE TABLE IF NOT EXISTS recette (
    id        INT AUTO_INCREMENT PRIMARY KEY,
    nom       VARCHAR(120) NOT NULL,
    famille   VARCHAR(40) NOT NULL,
    cout      DECIMAL(6,2) NOT NULL,
    image     VARCHAR(255),
    presence  TINYINT(1) NOT NULL DEFAULT 1,
    INDEX idx_recette_famille (famille)
) ENGINE=InnoDB;

-- commandes (les rondes)
-- cycle : placee -> piano -> quai -> envoyee
CREATE TABLE IF NOT EXISTS ronde (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    appel       INT NOT NULL,
    voie        ENUM('sur_place','emporter') NOT NULL DEFAULT 'sur_place',
    somme       DECIMAL(7,2) NOT NULL,
    pas         ENUM('placee','piano','quai','envoyee') NOT NULL DEFAULT 'placee',
    debut_le    DATETIME DEFAULT CURRENT_TIMESTAMP,
    bouclee_le  DATETIME DEFAULT NULL,
    INDEX idx_ronde_pas (pas)
) ENGINE=InnoDB;

-- lignes de detail
CREATE TABLE IF NOT EXISTS ronde_ligne (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    ronde_id    INT NOT NULL,
    nom         VARCHAR(255) NOT NULL,
    cout        DECIMAL(6,2) NOT NULL,
    quantite    INT NOT NULL DEFAULT 1,
    CONSTRAINT fk_ligne_ronde FOREIGN KEY (ronde_id) REFERENCES ronde(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3 comptes seed (mdp wakdo123)
INSERT INTO servant (alias, secret, poste) VALUES
    ('admin',    '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'admin'),
    ('cuisine',  '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'cuisine'),
    ('comptoir', '$2y$10$riCKrW30UUj8uucLzEgA1efr2wrZnZGfmkQbZnzD28vzS9NOWftg6', 'comptoir');

-- echantillon de carte
INSERT INTO recette (nom, famille, cout, image) VALUES
    ('Menu Le 280',     'menus',    8.80,  '/burgers/280.png'),
    ('Menu Big Tasty',  'menus',    10.60, '/burgers/BIG_TASTY_1_VIANDE.png'),
    ('Le 280',          'burgers',  6.80,  '/burgers/280.png'),
    ('Moyenne Frite',   'frites',   2.75,  '/frites/MOYENNE_FRITE.png'),
    ('Grande Frite',    'frites',   3.50,  '/frites/GRANDE_FRITE.png'),
    ('Coca Cola',       'boissons', 1.90,  '/boissons/coca-cola.png'),
    ('Eau plate',       'boissons', 1.00,  '/boissons/eau.png'),
    ('Sauce barbecue',  'sauces',   0.70,  '/sauces/classic-barbecue.png'),
    ('Sauce ketchup',   'sauces',   0.50,  '/sauces/ketchup.png');
