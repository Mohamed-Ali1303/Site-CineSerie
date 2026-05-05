CREATE DATABASE IF NOT EXISTS cine_series CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE cine_series;

CREATE TABLE IF NOT EXISTS utilisateur (
  id_utilisateur INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL UNIQUE,
  mot_de_passe VARCHAR(255) NOT NULL,
  date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS produit (
  id_produit INT AUTO_INCREMENT PRIMARY KEY,
  titre VARCHAR(150) NOT NULL,
  type VARCHAR(50) NOT NULL,
  genre VARCHAR(100) NOT NULL,
  prix DECIMAL(6,2) NOT NULL,
  image VARCHAR(255),
  description TEXT
);

CREATE TABLE IF NOT EXISTS message_contact (
  id_message INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL,
  email VARCHAR(150) NOT NULL,
  sujet VARCHAR(150) NOT NULL,
  message TEXT NOT NULL,
  date_message DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS commande (
  id_commande INT AUTO_INCREMENT PRIMARY KEY,
  date_commande DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(8,2) NOT NULL,
  statut VARCHAR(50) NOT NULL DEFAULT 'En attente',
  id_utilisateur INT NOT NULL,
  CONSTRAINT fk_commande_utilisateur FOREIGN KEY (id_utilisateur) REFERENCES utilisateur(id_utilisateur)
);

CREATE TABLE IF NOT EXISTS ligne_commande (
  id_commande INT NOT NULL,
  id_produit INT NOT NULL,
  quantite INT NOT NULL,
  prix_unitaire DECIMAL(6,2) NOT NULL,
  PRIMARY KEY (id_commande, id_produit),
  CONSTRAINT fk_ligne_commande FOREIGN KEY (id_commande) REFERENCES commande(id_commande),
  CONSTRAINT fk_ligne_produit FOREIGN KEY (id_produit) REFERENCES produit(id_produit)
);

INSERT INTO produit (titre,type,genre,prix,image,description) VALUES
('Interstellar','Film','Science-fiction',12.99,'https://images.unsplash.com/photo-1446776877081-d282a0f896e2?auto=format&fit=crop&w=900&q=80','Un voyage spatial spectaculaire autour du temps et de la survie humaine.'),
('Inception','Film','Action / Science-fiction',10.99,'https://images.unsplash.com/photo-1485846234645-a62644f84728?auto=format&fit=crop&w=900&q=80','Un thriller dans lequel les rêves deviennent un véritable terrain de mission.'),
('The Dark Knight','Film','Action',11.99,'https://images.unsplash.com/photo-1531259683007-016a7b628fc3?auto=format&fit=crop&w=900&q=80','Un film sombre et intense centré sur un héros masqué et son plus grand ennemi.'),
('Stranger Things','Série','Fantastique',14.99,'https://images.unsplash.com/photo-1518709268805-4e9042af2176?auto=format&fit=crop&w=900&q=80','Une série mystérieuse avec une ambiance années 80 et des phénomènes étranges.'),
('Breaking Bad','Série','Drame',16.99,'https://images.unsplash.com/photo-1517602302552-471fe67acf66?auto=format&fit=crop&w=900&q=80','La transformation progressive d’un professeur de chimie en criminel.'),
('Game of Thrones','Série','Fantasy',18.99,'https://images.unsplash.com/photo-1500530855697-b586d89ba3ee?auto=format&fit=crop&w=900&q=80','Une fresque épique faite de royaumes, d’alliances, de trahisons et de dragons.');
