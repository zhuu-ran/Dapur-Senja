-- Database Dapur Senja (impor lewat phpMyAdmin > Import)
-- Di hosting cPanel: buat database dari cPanel, lalu hapus 2 baris CREATE DATABASE dan USE di bawah.
CREATE DATABASE IF NOT EXISTS dapur_senja CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE dapur_senja;

-- PERHATIAN: impor ulang akan menghapus isi tabel lama.
-- Urutan hapus: tabel anak (menu) dulu, baru induknya.
DROP TABLE IF EXISTS menu, kategori_menu, reservasi, users;

CREATE TABLE users (
  id         INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama       VARCHAR(100) NOT NULL,
  email      VARCHAR(150) NOT NULL UNIQUE,
  password   VARCHAR(255) NOT NULL,  -- hasil password_hash(), bukan teks asli
  role       ENUM('admin') NOT NULL DEFAULT 'admin',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE kategori_menu (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL,
  slug          VARCHAR(100) NOT NULL UNIQUE,
  created_at    DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE menu (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  kategori_id INT UNSIGNED NOT NULL,
  nama_menu   VARCHAR(150) NOT NULL,
  deskripsi   TEXT NULL,
  harga       INT UNSIGNED NOT NULL,
  foto        VARCHAR(255) NULL,      -- nama file di public/assets/img/menu/
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  -- Relasi: kategori yang masih punya menu tidak bisa dihapus
  CONSTRAINT fk_menu_kategori FOREIGN KEY (kategori_id)
    REFERENCES kategori_menu (id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE reservasi (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama        VARCHAR(100) NOT NULL,
  email       VARCHAR(150) NOT NULL,
  no_hp       VARCHAR(20)  NOT NULL,
  tanggal     DATE NOT NULL,
  jam         TIME NOT NULL,
  jumlah_tamu INT UNSIGNED NOT NULL,
  catatan     TEXT NULL,
  status      ENUM('Menunggu','Dikonfirmasi','Selesai','Batal') NOT NULL DEFAULT 'Menunggu',
  created_at  DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Akun admin demo: admin@dapursenja.id / admin123 (ganti sebelum online)
INSERT INTO users (nama, email, password, role) VALUES
('Admin Dapur Senja', 'admin@dapursenja.id', '$2y$10$q6/2184xkz1/S21pPDmubOjNWOTubH8mV2cvTZRBJ0vXad60ynhOG', 'admin');

INSERT INTO kategori_menu (id, nama_kategori, slug) VALUES
(1, 'Pembuka', 'pembuka'),
(2, 'Hidangan Utama', 'utama'),
(3, 'Minuman', 'minuman'),
(4, 'Penutup', 'penutup');

INSERT INTO menu (kategori_id, nama_menu, deskripsi, harga, foto) VALUES
(1, 'Lumpia Senja', 'Lumpia goreng renyah isi sayur & ayam dengan saus manis pedas', 25000, 'menu-item-1.png'),
(1, 'Tahu Lada Garam', 'Potongan tahu crispy dengan bawang putih goreng & cabai rawit', 22000, 'menu-item-2.png'),
(1, 'Salad Mangga Muda', 'Irisan mangga segar, kacang sangrai, & dressing jeruk nipis', 28000, 'menu-item-3.png'),
(2, 'Nasi Bakar Ayam', 'Nasi gurih daun kemangi, ayam suwir pedas, sambal terasi', 42000, 'menu-item-4.png'),
(2, 'Iga Bakar Madu', 'Iga sapi empuk dengan olesan madu kecap & nasi hangat', 75000, 'menu-item-5.png'),
(2, 'Gurame Asam Manis', 'Ikan gurame goreng kering dengan siraman saus nanas segar', 68000, 'menu-item-6.png'),
(3, 'Es Kopi Senja', 'Espresso house blend, susu segar, & gula aren alami', 24000, 'menu-item-1.png'),
(3, 'Wedang Jahe Madu', 'Seduhan jahe merah hangat, serai, & madu murni', 20000, 'menu-item-2.png'),
(3, 'Lychee Tea', 'Teh melati dingin dengan buah leci utuh & daun mint', 22000, 'menu-item-3.png'),
(4, 'Pisang Goreng Aren', 'Pisang kepok krispi dengan taburan keju & saus gula aren', 25000, 'menu-item-4.png'),
(4, 'Puding Kelapa Muda', 'Puding lembut beraroma pandan dengan daging kelapa muda', 24000, 'menu-item-5.png'),
(4, 'Es Campur Senja', 'Kombinasi alpukat, nangka, cincau, & susu kental manis', 28000, 'menu-item-6.png');

INSERT INTO reservasi (nama, email, no_hp, tanggal, jam, jumlah_tamu, catatan, status) VALUES
('Andi Saputra', 'andi@example.com', '081200000001', '2027-01-02', '18:00:00', 4, 'Dekat jendela', 'Menunggu'),
('Siti Rahma',   'siti@example.com', '081200000002', '2027-01-02', '19:00:00', 2, NULL, 'Dikonfirmasi'),
('Budi Santoso', 'budi@example.com', '081200000003', '2027-01-03', '19:30:00', 6, 'Acara ulang tahun', 'Menunggu'),
('Dewi Lestari', 'dewi@example.com', '081200000004', '2026-12-27', '12:00:00', 3, NULL, 'Selesai'),
('Rizky Pratama','rizky@example.com','081200000005', '2026-12-28', '20:00:00', 5, NULL, 'Batal');
