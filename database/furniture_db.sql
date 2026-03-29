-- ============================================================
-- Revive Home Furniture - Database Schema
-- Import this file in phpMyAdmin or run: mysql -u root -p < furniture_db.sql
-- ============================================================

CREATE DATABASE IF NOT EXISTS furniture_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE furniture_db;

-- Products table
CREATE TABLE IF NOT EXISTS products (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(255) NOT NULL,
    description TEXT,
    price       DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    category    ENUM('living','bedroom','dining','storage','other') NOT NULL DEFAULT 'other',
    image       VARCHAR(255) DEFAULT 'default.jpg',
    status      ENUM('available','sold') NOT NULL DEFAULT 'available',
    featured    TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Customer messages table
CREATE TABLE IF NOT EXISTS messages (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    name        VARCHAR(150) NOT NULL,
    email       VARCHAR(255) NOT NULL,
    message     TEXT NOT NULL,
    is_read     TINYINT(1) NOT NULL DEFAULT 0,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Settings table (key-value store)
CREATE TABLE IF NOT EXISTS settings (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_val TEXT NOT NULL
) ENGINE=InnoDB;

-- Admin users table
CREATE TABLE IF NOT EXISTS admin_users (
    id          INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(100) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    created_at  DATETIME DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- ============================================================
-- Default seed data
-- ============================================================

-- Default admin: username=admin, password=admin123
INSERT INTO admin_users (username, password) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Default settings
INSERT INTO settings (setting_key, setting_val) VALUES
('business_name',  'Revive Home Furniture'),
('tagline',        'Affordable Quality Used Furniture - Dar es Salaam'),
('whatsapp',       '255776223322'),
('email',          'hello@revivehome.co.tz'),
('location',       'Masaki, Dar es Salaam, Tanzania'),
('facebook',       ''),
('instagram',      '');

-- Sample products
INSERT INTO products (name, description, price, category, image, status, featured) VALUES
('Vintage Leather Sofa',     'A beautiful 3-seater genuine leather sofa in rich mahogany brown. Shows slight patina giving it a beautiful vintage character.', 450000, 'living',  'featured-1.jpg', 'available', 1),
('Solid Oak Dining Table',   'A robust 6-seater dining table made from solid oak. Freshly polished and extremely durable for family meals.',                   300000, 'dining',  'featured-2.jpg', 'available', 1),
('Mid-Century Armchair',     'An elegant accent chair featuring tapered wooden legs and mustard yellow upholstery. Perfect reading companion.',               150000, 'living',  'featured-3.jpg', 'available', 1),
('Queen Size Wood Bed Frame','A sturdy wooden bed frame with a slatted headboard design. Mattress not included. Easy to assemble.',                            250000, 'bedroom', 'bed.jpg',        'available', 0),
('Classic 2-Door Wardrobe',  'A spacious wardrobe featuring a hanging rail over a wide bottom drawer. Finished in a warm pine veneer.',                       280000, 'storage', 'wardrobe.jpg',   'available', 0),
('Pair of Bedside Tables',   'A matching set of two bedside tables, each with a single drawer and an open shelf underneath.',                                 120000, 'bedroom', 'nightstand.jpg', 'sold',      0);
