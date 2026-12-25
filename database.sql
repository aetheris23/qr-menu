CREATE DATABASE IF NOT EXISTS qr_menu_umkm CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE qr_menu_umkm;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(120) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama_toko VARCHAR(120) NOT NULL,
  slug VARCHAR(140) NOT NULL UNIQUE,
  jenis_usaha ENUM('warung','kafe','restoran') DEFAULT 'warung',
  logo VARCHAR(255) DEFAULT NULL,
  no_hp VARCHAR(20) DEFAULT NULL,
  alamat VARCHAR(255) DEFAULT NULL,
  trial_selesai DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE paket (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(20) NOT NULL,
  nama VARCHAR(50) NOT NULL,
  harga INT NOT NULL,
  max_menu INT NOT NULL DEFAULT 0,
  max_kategori INT NOT NULL DEFAULT 0,
  deskripsi VARCHAR(255)
) ENGINE=InnoDB;

INSERT INTO paket (kode, nama, harga, max_menu, max_kategori, deskripsi) VALUES
('WARUNG','Paket Warung',15000,20,5,'Cocok untuk warung makan, angkringan, gorengan.'),
('KAFE','Paket Kafe',30000,100,15,'Cocok untuk kafe, kedai kopi, dan katering.'),
('RESTO','Paket Restoran',50000,0,0,'Menu & kategori tanpa batas untuk restoran.');

CREATE TABLE langganan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  paket_id INT NOT NULL,
  tanggal_mulai DATE NOT NULL,
  tanggal_selesai DATE NOT NULL,
  status ENUM('menunggu','aktif','habis') DEFAULT 'aktif',
  metode VARCHAR(50),
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (paket_id) REFERENCES paket(id)
) ENGINE=InnoDB;

CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  nama VARCHAR(60) NOT NULL,
  urut INT DEFAULT 0,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE menu (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  kategori_id INT NOT NULL,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL DEFAULT 0,
  deskripsi VARCHAR(255),
  foto VARCHAR(255) DEFAULT NULL,
  tersedia TINYINT(1) DEFAULT 1,
  favorit TINYINT(1) DEFAULT 0,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id) ON DELETE CASCADE
) ENGINE=InnoDB;