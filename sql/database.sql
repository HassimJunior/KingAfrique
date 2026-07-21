-- Base de données : Plateforme de petites annonces
-- A importer via phpMyAdmin ou en ligne de commande MySQL

CREATE DATABASE IF NOT EXISTS petites_annonces CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE petites_annonces;

-- Table des utilisateurs
CREATE TABLE utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255) NOT NULL,
    telephone VARCHAR(30),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
);

-- Table des annonces
CREATE TABLE annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titre VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    prix DECIMAL(12,2) NOT NULL,
    ville VARCHAR(100),
    id_utilisateur INT NOT NULL,
    id_categorie INT NOT NULL,
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_utilisateur) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    FOREIGN KEY (id_categorie) REFERENCES categories(id) ON DELETE CASCADE
);

-- Table des images d'annonces (3 images max par annonce, gérées côté PHP)
CREATE TABLE images_annonces (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_annonce INT NOT NULL,
    nom_fichier VARCHAR(255) NOT NULL,
    ordre INT NOT NULL DEFAULT 1,
    FOREIGN KEY (id_annonce) REFERENCES annonces(id) ON DELETE CASCADE
);

-- Catégories de base
INSERT INTO categories (nom) VALUES
('Véhicules'),
('Immobilier'),
('Électronique'),
('Mode'),
('Maison & Meubles'),
('Autres');
