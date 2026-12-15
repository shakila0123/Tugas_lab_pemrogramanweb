CREATE DATABASE IF NOT EXISTS db_lab_018_033;
USE db_lab_018_033;

DROP TABLE IF EXISTS alat;

CREATE TABLE alat (
    id INT PRIMARY KEY AUTO_INCREMENT,
    kode_alat VARCHAR(8) NOT NULL UNIQUE,
    nama_alat VARCHAR(100) NOT NULL,
    merk VARCHAR(50) NOT NULL,
    tahun_beli INT NOT NULL,
    jumlah INT NOT NULL,
    kondisi VARCHAR(20) NOT NULL
);

INSERT INTO alat (kode_alat, nama_alat, merk, tahun_beli, jumlah, kondisi) VALUES
('A001', 'alat A', 'merk A', 2000, 4, 'Baik'),
('A002', 'alat B', 'merk B', 2001, 7, 'Rusak Ringan'),
('A003', 'alat C', 'merk C', 2001, 3, 'Baik'),
('A004', 'alat D', 'merk D', 2002, 5, 'Rusak Berat'),
('A005', 'alat E', 'merk E', 2002, 7, 'Rusak Ringan');
