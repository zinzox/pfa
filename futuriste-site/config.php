<?php
// Configuration de connexion à la base de données MySQL

// Paramètres de connexion XAMPP (par défaut)
$serveur = 'localhost';
$utilisateur = 'root';
$motdepasse = '';
$base_donnees = 'futuriste_site';

// Créer la connexion
$conn = new mysqli($serveur, $utilisateur, $motdepasse);

// Vérifier la connexion
if ($conn->connect_error) {
    die(json_encode(['erreur' => 'Erreur de connexion: ' . $conn->connect_error]));
}

// Créer la base de données si elle n'existe pas
$sql_db = "CREATE DATABASE IF NOT EXISTS $base_donnees CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci";
if (!$conn->query($sql_db)) {
    die(json_encode(['erreur' => 'Erreur création BD: ' . $conn->error]));
}

// Sélectionner la base de données
$conn->select_db($base_donnees);

// Vérifier que la table messages existe, sinon la créer
$sql_table_messages = "CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    sujet VARCHAR(255) NOT NULL,
    service VARCHAR(100) NOT NULL,
    message LONGTEXT NOT NULL,
    accepte TINYINT(1),
    date_creation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(50) DEFAULT 'nouveau',
    INDEX idx_email (email),
    INDEX idx_date (date_creation)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($sql_table_messages)) {
    die(json_encode(['erreur' => 'Erreur création table messages: ' . $conn->error]));
}

// Vérifier que la table utilisateurs existe, sinon la créer
$sql_table_users = "CREATE TABLE IF NOT EXISTS utilisateurs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    prenom VARCHAR(100) NOT NULL,
    nom VARCHAR(100) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    niveau VARCHAR(100),
    filiere VARCHAR(100),
    mot_de_passe VARCHAR(255) NOT NULL,
    bio LONGTEXT,
    accepte_conditions TINYINT(1) DEFAULT 1,
    date_inscription TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    statut VARCHAR(50) DEFAULT 'actif',
    INDEX idx_email (email),
    INDEX idx_date (date_inscription)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci";

if (!$conn->query($sql_table_users)) {
    die(json_encode(['erreur' => 'Erreur création table utilisateurs: ' . $conn->error]));
}

// Définir le charset UTF-8
$conn->set_charset("utf8mb4");
?>
