-- Buat database yolo
CREATE DATABASE IF NOT EXISTS yolo;
USE yolo;

-- Tabel categories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabel products
CREATE TABLE IF NOT EXISTS products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    description TEXT,
    price DECIMAL(12,2) NOT NULL,
    stock INT NOT NULL DEFAULT 0,
    category_id INT NOT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE RESTRICT
);

-- Data awal categories
INSERT INTO categories (name) VALUES
('Elektronik'),
('Pakaian'),
('Makanan & Minuman'),
('Perabot Rumah');

-- Data awal products
INSERT INTO products (name, description, price, stock, category_id) VALUES
('Laptop ASUS ROG', 'Laptop gaming bertenaga tinggi', 15000000.00, 10, 1),
('Kemeja Flannel', 'Bahan premium, nyaman dipakai', 250000.00, 50, 2),
('Kopi Arabika 250g', 'Kopi specialty single origin', 85000.00, 100, 3),
('Kursi Ergonomis', 'Kursi kantor dengan lumbar support', 2100000.00, 15, 4),
('Mouse Gaming RGB', 'DPI tinggi, respon cepat', 450000.00, 30, 1);
