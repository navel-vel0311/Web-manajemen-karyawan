CREATE DATABASE IF NOT EXISTS db_karyawan
    CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_karyawan;

CREATE TABLE IF NOT EXISTS departemen (
    id_departemen INT AUTO_INCREMENT PRIMARY KEY,
    nama_departemen VARCHAR(100) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS karyawan (
    id_karyawan INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    jabatan VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    id_departemen INT NOT NULL,
    CONSTRAINT fk_karyawan_departemen
        FOREIGN KEY (id_departemen)
        REFERENCES departemen(id_departemen)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT IGNORE INTO departemen (nama_departemen) VALUES
('Human Resource'),
('Teknologi Informasi'),
('Keuangan'),
('Pemasaran');

INSERT INTO karyawan (nama, jabatan, email, id_departemen)
SELECT 'Andi', 'Staff HR', 'andi@perusahaan.com', id_departemen
FROM departemen WHERE nama_departemen = 'Human Resource'
AND NOT EXISTS (SELECT 1 FROM karyawan WHERE email = 'andi@perusahaan.com');

INSERT INTO karyawan (nama, jabatan, email, id_departemen)
SELECT 'Budi', 'Programmer', 'budi@perusahaan.com', id_departemen
FROM departemen WHERE nama_departemen = 'Teknologi Informasi'
AND NOT EXISTS (SELECT 1 FROM karyawan WHERE email = 'budi@perusahaan.com');

INSERT INTO karyawan (nama, jabatan, email, id_departemen)
SELECT 'Citra', 'Akuntan', 'citra@perusahaan.com', id_departemen
FROM departemen WHERE nama_departemen = 'Keuangan'
AND NOT EXISTS (SELECT 1 FROM karyawan WHERE email = 'citra@perusahaan.com');

INSERT INTO karyawan (nama, jabatan, email, id_departemen)
SELECT 'Deni', 'Network Engineer', 'deni@perusahaan.com', id_departemen
FROM departemen WHERE nama_departemen = 'Teknologi Informasi'
AND NOT EXISTS (SELECT 1 FROM karyawan WHERE email = 'deni@perusahaan.com');

INSERT INTO karyawan (nama, jabatan, email, id_departemen)
SELECT 'Eka', 'Marketing', 'eka@perusahaan.com', id_departemen
FROM departemen WHERE nama_departemen = 'Pemasaran'
AND NOT EXISTS (SELECT 1 FROM karyawan WHERE email = 'eka@perusahaan.com');
