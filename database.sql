-- =====================================
-- DATABASE
-- =====================================
DROP DATABASE IF EXISTS cafelink;
CREATE DATABASE cafelink;
USE cafelink;

-- =====================================
-- USERS
-- =====================================
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- PROFILE USAHA
-- =====================================
CREATE TABLE profiles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_usaha VARCHAR(150) NOT NULL,
    logo VARCHAR(255),
    banner VARCHAR(255),
    deskripsi TEXT,
    alamat TEXT,
    whatsapp VARCHAR(20),
    jam_operasional VARCHAR(100),
    maps_link TEXT,
    instagram VARCHAR(255),
    tiktok VARCHAR(255),
    facebook VARCHAR(255),
    website VARCHAR(255),
    total_kunjungan INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- KATEGORI MENU
-- =====================================
CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- MENU
-- =====================================
CREATE TABLE menus (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kategori_id INT NOT NULL,
    nama_menu VARCHAR(150) NOT NULL,
    harga DECIMAL(12,2) NOT NULL,
    foto VARCHAR(255),
    deskripsi TEXT,
    status_menu ENUM('Tersedia','Habis') DEFAULT 'Tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    
    CONSTRAINT fk_menu_kategori
    FOREIGN KEY (kategori_id)
    REFERENCES categories(id)
    ON DELETE CASCADE
);

-- =====================================
-- VISITORS
-- =====================================
CREATE TABLE visitors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip_address VARCHAR(50),
    user_agent TEXT,
    visited_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- =====================================
-- DATA AWAL ADMIN
-- password : admin123
-- =====================================
INSERT INTO users (
    nama,
    email,
    password
) VALUES (
    'Administrator',
    'admin@cafelink.com',
    MD5('admin123')
);

-- =====================================
-- DATA AWAL PROFILE
-- =====================================
INSERT INTO profiles (
    nama_usaha,
    deskripsi,
    alamat,
    whatsapp,
    jam_operasional,
    maps_link,
    instagram,
    tiktok,
    facebook,
    website
) VALUES (
    'CafeLink Demo',
    'Selamat datang di CafeLink Demo',
    'Jl. Contoh No. 123',
    '628123456789',
    '08:00 - 22:00',
    'https://maps.google.com',
    '',
    '',
    '',
    ''
);

-- =====================================
-- DATA AWAL KATEGORI
-- =====================================
INSERT INTO categories (nama_kategori) VALUES
('Makanan'),
('Minuman'),
('Dessert'),
('Snack');

-- =====================================
-- DATA AWAL MENU
-- =====================================
INSERT INTO menus (
    kategori_id,
    nama_menu,
    harga,
    deskripsi
) VALUES
(
    1,
    'Nasi Goreng Spesial',
    25000,
    'Nasi goreng dengan topping telur dan ayam'
),
(
    2,
    'Es Kopi Susu',
    18000,
    'Kopi susu segar dengan gula aren'
),
(
    3,
    'Brownies Coklat',
    15000,
    'Brownies lembut dengan topping coklat'
),
(
    4,
    'Kentang Goreng',
    12000,
    'Kentang goreng crispy'
);