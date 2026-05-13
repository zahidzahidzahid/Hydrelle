CREATE DATABASE IF NOT EXISTS hydrelle_db;
USE hydrelle_db;

CREATE TABLE IF NOT EXISTS produk (
    id_produk   INT(6) NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    tagline     VARCHAR(150) NOT NULL,
    deskripsi   TEXT NOT NULL,
    harga_min   INT(10) NOT NULL,
    harga_max   INT(10) NOT NULL,
    kategori    VARCHAR(50) NOT NULL,
    badge       VARCHAR(50) DEFAULT NULL,
    emoji       VARCHAR(10) DEFAULT '🧴',
    gambar      VARCHAR(100) DEFAULT NULL,
    PRIMARY KEY (id_produk)
);

CREATE TABLE IF NOT EXISTS pesanan (
    id_pesanan  INT(6) NOT NULL AUTO_INCREMENT,
    nama        VARCHAR(100) NOT NULL,
    email       VARCHAR(100) NOT NULL,
    telepon     VARCHAR(20) NOT NULL,
    id_produk   INT(6) NOT NULL,
    jumlah      INT(5) NOT NULL DEFAULT 1,
    catatan     TEXT,
    status      VARCHAR(20) DEFAULT 'pending',
    tgl_pesan   DATETIME DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id_pesanan)
);

CREATE TABLE IF NOT EXISTS admin (
    id          INT(6) NOT NULL AUTO_INCREMENT,
    username    VARCHAR(50) NOT NULL,
    password    VARCHAR(255) NOT NULL,
    PRIMARY KEY (id)
);

INSERT INTO produk (nama, tagline, deskripsi, harga_min, harga_max, kategori, badge, emoji, gambar) VALUES
('Hydrelle Body Lotion', '24-hour moisture, all day comfort', 
 'Lotion premium dengan formula moisture-lock yang menjaga kelembapan kulit hingga 24 jam. Tekstur rich namun tidak lengket, meresap sempurna dalam hitungan detik. Cocok untuk semua jenis kulit.', 
 180000, 250000, 'Lotion', 'anchor', '🧴', 'body-lotion.png'),

('Hydrelle Body Oil', 'Luxury dry-touch ritual oil', 
 'Body oil premium dengan dry-touch formula — meresap cepat tanpa rasa berminyak. Diperkaya dengan campuran botanical oil pilihan untuk kulit yang tampak bercahaya dan terhidrasi sepanjang hari.', 
 280000, 380000, 'Oil', 'premium', '✨', 'body-oil.png'),

('Hydrelle Shower Soap', 'Moisture-lock cleansing bar', 
 'Sabun mandi pertama yang tidak mengeringkan kulit. Formula moisture-lock memastikan barrier kulit tetap terjaga setiap kali mandi. Titik masuk terbaik untuk memulai rutinitas Hydrelle.', 
 75000, 120000, 'Soap', 'funnel', '🧴', 'foam-soap.png'),

('Hydrelle Gift Set', 'The complete hydration ritual', 
 'Set lengkap tiga produk Hydrelle dalam kemasan eksklusif. Hadiah premium terbaik untuk orang-orang spesial — ulang tahun, pernikahan, atau apresiasi korporat.', 
 550000, 700000, 'Gift Set', NULL, '🎁', 'giftbox.png');


('admin1234', 'admin1234');
