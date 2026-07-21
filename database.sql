-- ===================================================
-- DATABASE
-- ===================================================

CREATE DATABASE IF NOT EXISTS db_sawargi_restaurant;
USE db_sawargi_restaurant;

-- ===================================================
-- USERS
-- ===================================================

CREATE TABLE pelanggan (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(20) NOT NULL,
    email VARCHAR(10) NOT NULL UNIQUE,
    no_telepon VARCHAR(15),
    password VARCHAR(30) NOT NULL,
    role ENUM('admin','pelanggan') NOT NULL,
    foto VARCHAR(50),
    status ENUM('aktif','nonaktif') DEFAULT 'aktif',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================================================
-- KATEGORI MENU
-- ===================================================

CREATE TABLE kategori_menu (
    id_kategori INT AUTO_INCREMENT PRIMARY KEY,
    nama_kategori VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================================================
-- MENU
-- ===================================================

CREATE TABLE menu (
    id_menu INT AUTO_INCREMENT PRIMARY KEY,
    id_kategori INT NOT NULL,
    nama_menu VARCHAR(50) NOT NULL,
    deskripsi TEXT,
    harga DECIMAL(12,2),
    foto VARCHAR(50),
    status ENUM('tersedia','habis') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_menu_kategori
    FOREIGN KEY(id_kategori)
    REFERENCES kategori_menu(id_kategori)
    ON UPDATE CASCADE
    ON DELETE RESTRICT
);

-- ===================================================
-- MEJA
-- ===================================================

CREATE TABLE meja (
    id_meja INT AUTO_INCREMENT PRIMARY KEY,
    nomor_meja VARCHAR(20) UNIQUE,
    kapasitas INT,
    lokasi VARCHAR(100),
    status ENUM('tersedia','tidak aktif') DEFAULT 'tersedia',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================================================
-- RESERVASI
-- ===================================================

CREATE TABLE reservasi (

    id_reservasi INT AUTO_INCREMENT PRIMARY KEY,

    kode_reservasi VARCHAR(30) UNIQUE,

    id_user INT,

    id_meja INT,

    nama_pelanggan VARCHAR(100),

    no_telepon VARCHAR(20),

    email VARCHAR(100),

    tanggal_reservasi DATE,

    waktu_reservasi TIME,

    jumlah_tamu INT,

    jenis_acara VARCHAR(100),

    catatan TEXT,

    status ENUM(
        'menunggu',
        'dikonfirmasi',
        'ditolak',
        'selesai',
        'dibatalkan'
    ) DEFAULT 'menunggu',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_reservasi_user
    FOREIGN KEY(id_user)
    REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE CASCADE,

    CONSTRAINT fk_reservasi_meja
    FOREIGN KEY(id_meja)
    REFERENCES meja(id_meja)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

-- ===================================================
-- TESTIMONI
-- ===================================================

CREATE TABLE testimoni (

    id_testimoni INT AUTO_INCREMENT PRIMARY KEY,

    id_user INT,

    komentar TEXT,

    rating INT,

    status ENUM(
        'menunggu',
        'ditampilkan',
        'ditolak'
    ) DEFAULT 'menunggu',

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_testimoni_user
    FOREIGN KEY(id_user)
    REFERENCES users(id_user)
    ON UPDATE CASCADE
    ON DELETE CASCADE
);

-- ===================================================
-- GALERI
-- ===================================================

CREATE TABLE galeri (

    id_galeri INT AUTO_INCREMENT PRIMARY KEY,

    judul VARCHAR(150),

    foto VARCHAR(255),

    keterangan TEXT,

    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- ===================================================
-- PENGATURAN
-- ===================================================

CREATE TABLE pengaturan (

    id_pengaturan INT AUTO_INCREMENT PRIMARY KEY,

    nama_restoran VARCHAR(20),

    alamat TEXT,

    no_telepon VARCHAR(15),

    email VARCHAR(20),

    jam_operasional VARCHAR(15),

    deskripsi TEXT,

    instagram VARCHAR(30),

    facebook VARCHAR(30),

    maps TEXT
);

-- ===================================================
-- DATA AWAL
-- ===================================================

-- ADMIN

INSERT INTO users
(nama,email,no_telepon,password,role,status)

VALUES

(
'Administrator',
'admin@sawargi.com',
'081234567890',
'$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
'admin',
'aktif'
);

-- PASSWORD = password

-- ===================================================
-- KATEGORI
-- ===================================================

INSERT INTO kategori_menu(nama_kategori)

VALUES

('Makanan'),

('Minuman'),

('Dessert'),

('Paket');

-- ===================================================
-- MENU
-- ===================================================

INSERT INTO menu
(id_kategori,nama_menu,deskripsi,harga,status)

VALUES

(1,'Nasi Goreng Sawargi','Nasi goreng spesial',35000,'tersedia'),

(1,'Ayam Bakar','Ayam bakar madu',45000,'tersedia'),

(1,'Sate Maranggi','Sate khas Sunda',50000,'tersedia'),

(2,'Es Teh Manis','Teh segar',10000,'tersedia'),

(2,'Jus Alpukat','Fresh alpukat',18000,'tersedia'),

(3,'Ice Cream','Vanilla',22000,'tersedia'),

(3,'Brownies','Brownies coklat',25000,'tersedia'),

(4,'Paket Keluarga','Paket untuk 4 orang',175000,'tersedia');

-- ===================================================
-- MEJA
-- ===================================================

INSERT INTO meja
(nomor_meja,kapasitas,lokasi,status)

VALUES

('A1',2,'Indoor','tersedia'),

('A2',2,'Indoor','tersedia'),

('A3',4,'Indoor','tersedia'),

('A4',4,'Indoor','tersedia'),

('B1',6,'Outdoor','tersedia'),

('B2',6,'Outdoor','tersedia'),

('B3',8,'Outdoor','tersedia'),

('VIP1',10,'VIP','tersedia'),

('VIP2',12,'VIP','tersedia'),

('VIP3',20,'VIP','tersedia');

-- ===================================================
-- PENGATURAN
-- ===================================================

INSERT INTO pengaturan

(
nama_restoran,
alamat,
no_telepon,
email,
jam_operasional,
deskripsi,
instagram,
facebook,
maps
)

VALUES

(
'Sawargi Restaurant',
'Jl. Contoh No.123, Bandung',
'0221234567',
'info@sawargi.com',
'09.00 - 22.00 WIB',
'Restoran khas Sunda dengan reservasi online.',
'https://instagram.com/sawargi',
'https://facebook.com/sawargi',
'https://maps.google.com'
);