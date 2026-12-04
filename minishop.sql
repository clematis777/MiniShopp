DROP DATABASE IF EXISTS minishop;
CREATE DATABASE minishop CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE minishop;

CREATE TABLE utilisateurs (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom          VARCHAR(100)  NOT NULL,
    email        VARCHAR(150)  NOT NULL UNIQUE,
    mot_de_passe VARCHAR(255)  NOT NULL,              
    role         ENUM('client','admin') NOT NULL DEFAULT 'client',
    created_at   TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE produits (
    id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nom         VARCHAR(150)  NOT NULL,
    description TEXT          NOT NULL,
    prix        DECIMAL(10,2) NOT NULL CHECK (prix >= 0),
    created_at  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE commandes (
    id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    utilisateur_id INT UNSIGNED  NOT NULL,
    total          DECIMAL(10,2) NOT NULL,
    created_at     TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE lignes_commande (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    commande_id   INT UNSIGNED  NOT NULL,
    produit_id    INT UNSIGNED  NOT NULL,
    quantite      INT UNSIGNED  NOT NULL CHECK (quantite > 0),
    prix_unitaire DECIMAL(10,2) NOT NULL,             -- prix figé au moment de l'achat
    FOREIGN KEY (commande_id) REFERENCES commandes(id) ON DELETE CASCADE,
    FOREIGN KEY (produit_id)  REFERENCES produits(id)  ON DELETE RESTRICT
) ENGINE=InnoDB;


INSERT INTO utilisateurs (nom, email, mot_de_passe, role) VALUES
('Administrateur', 'admin@minishop.ma',
 '$2y$10$pA6ZQhJtaN4bWVBw3vhIb.k6JFzetUy4aoa5gZPMPPEMP5LufAuc2', 'admin'),
('Sara Client', 'client@minishop.ma',
 '$2y$10$M6XSLnUJX7uLZk/6KaFgieX9S7PClAGFxGvI7B5aVh2.KblX1Aa2C', 'client');

INSERT INTO produits (nom, description, prix) VALUES
('Bague Solitaire Or 18 carats', 'Bague solitaire en or jaune 18 carats sertie d''un oxyde de zirconium brillant. Finition polie miroir, livrée dans un écrin. Idéale pour une demande en mariage ou un cadeau d''exception.', 4200.00),
('Chaîne Maille Forçat Or 18K', 'Chaîne en or 18 carats, maille forçat, longueur 45 cm, fermoir mousqueton sécurisé.', 6800.00),
('Bracelet Jonc Or Jaune', 'Bracelet jonc rigide en or jaune 18 carats, finition lisse et brillante, taille ajustable.', 5400.00),
('Boucles d''oreilles Créoles Or', 'Créoles en or jaune 18 carats de 20 mm de diamètre, fermeture à clic sécurisée, légères et confortables à porter toute la journée, aussi bien au bureau qu''en soirée.', 2350.00),
('Pendentif Main de Fatma Or', 'Pendentif Khamsa en or 18 carats, motif ajouré finement ciselé, symbole de protection traditionnel. Vendu avec une chaîne fine de 42 cm.', 3100.00),
('Alliance Or Blanc 18 carats', 'Alliance en or blanc 18 carats, largeur 3 mm, intérieur confort, finition satinée. Gravure personnalisée offerte sur demande pour marquer votre date de mariage.', 3650.00),
('Gourmette Homme Or 18K', 'Gourmette homme en or 18 carats, plaque gravable, maille gourmette de 20 cm.', 7900.00),
('Parure Collier et Boucles Or Rose', 'Parure complète en or rose 18 carats composée d''un collier et de boucles d''oreilles assorties, ornée de petites pierres blanches. Présentée dans un coffret cadeau luxueux, elle convient parfaitement aux grandes occasions.', 9500.00);