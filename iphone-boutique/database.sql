-- Base de données : Boutique iPhone
CREATE DATABASE IF NOT EXISTS boutique_iphone CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE boutique_iphone;

-- Table utilisateurs (propriétaires de la boutique)
CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom_boutique VARCHAR(100) NOT NULL,
    nom_proprietaire VARCHAR(100) NOT NULL,
    prenom_proprietaire VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    telephone VARCHAR(20),
    adresse TEXT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    logo VARCHAR(255) DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table factures
CREATE TABLE IF NOT EXISTS factures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_facture VARCHAR(20) UNIQUE NOT NULL,
    utilisateur_id INT NOT NULL,
    -- Infos client
    client_nom VARCHAR(100) NOT NULL,
    client_prenom VARCHAR(100) NOT NULL,
    client_telephone VARCHAR(20) NOT NULL,
    -- Infos produit
    imei VARCHAR(20) NOT NULL,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(100) NOT NULL,
    prix_unitaire DECIMAL(12,2) NOT NULL,
    quantite INT NOT NULL DEFAULT 1,
    -- Calculs
    montant_total DECIMAL(12,2) NOT NULL,
    -- Signature (base64)
    signature TEXT DEFAULT NULL,
    -- Méta
    statut ENUM('brouillon', 'validee', 'annulee') DEFAULT 'validee',
    notes TEXT DEFAULT NULL,
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP,
    date_modification DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (utilisateur_id) REFERENCES utilisateurs(id) ON DELETE CASCADE,
    INDEX idx_numero (numero_facture),
    INDEX idx_telephone (client_telephone),
    INDEX idx_date (date_creation)
);

-- Utilisateur de démonstration (password: Admin2026)
INSERT INTO utilisateurs (nom_boutique, nom_proprietaire, prenom_proprietaire, email, telephone, adresse, username, password)
VALUES (
    'iPhone Store Dakar',
    'Diallo',
    'Mamadou',
    'mamadou@iphonestore.sn',
    '+221 77 000 00 00',
    'Plateau, Dakar, Sénégal',
    'admin',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.ucrm3a.OU'
);
