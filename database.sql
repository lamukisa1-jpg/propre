-- Créer la base de données
CREATE DATABASE IF NOT EXISTS restaurant_menu;
USE restaurant_menu;

-- Table des administrateurs
CREATE TABLE IF NOT EXISTS admins (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    description TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table des articles
CREATE TABLE IF NOT EXISTS items (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    price DECIMAL(10, 2) NOT NULL,
    category_id INT,
    image VARCHAR(255),
    active TINYINT DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

-- Insérer un admin par défaut
INSERT INTO admins (name, email, password) VALUES 
('Admin', 'admin@restaurant.com', '$2y$10$YourHashedPasswordHere');

-- Insérer des catégories d'exemple
INSERT INTO categories (name, description) VALUES 
('Pizzas', 'Nos délicieuses pizzas artisanales'),
('Pâtes', 'Pâtes fraîches et sauces traditionnelles'),
('Salades', 'Salades fraiches et saines'),
('Desserts', 'Douceurs gourmandes'),
('Boissons', 'Boissons chaudes et froides');