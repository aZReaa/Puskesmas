CREATE DATABASE IF NOT EXISTS project_nurtiana CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE project_nurtiana;

CREATE TABLE IF NOT EXISTS ibu_hamil (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(30) NOT NULL UNIQUE,
    no_kk VARCHAR(30) NOT NULL,
    nama_lengkap VARCHAR(150) NOT NULL,
    tempat_lahir VARCHAR(100) NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat TEXT NOT NULL,
    no_hp VARCHAR(20) NOT NULL,
    golongan_darah VARCHAR(5) NOT NULL,
    status_pernikahan VARCHAR(50) NOT NULL,
    pekerjaan VARCHAR(100) NOT NULL,
    hpht DATE NULL,
    hpl DATE NULL,
    status_imunisasi VARCHAR(100) NOT NULL DEFAULT 'Belum tercatat',
    tanggal_imunisasi_terakhir DATE NULL,
    jadwal_imunisasi_berikutnya DATE NULL,
    catatan_imunisasi TEXT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL
);

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ibu_hamil_id INT UNSIGNED NULL UNIQUE,
    nama_lengkap VARCHAR(150) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('bidan', 'ibu_hamil') NOT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_users_ibu_hamil
        FOREIGN KEY (ibu_hamil_id) REFERENCES ibu_hamil(id)
        ON DELETE SET NULL
        ON UPDATE CASCADE
);

CREATE TABLE IF NOT EXISTS kunjungan_anc (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    ibu_hamil_id INT UNSIGNED NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    usia_kehamilan_minggu INT UNSIGNED NULL,
    keluhan TEXT NOT NULL,
    tekanan_darah VARCHAR(20) NOT NULL,
    berat_badan DECIMAL(5,2) NULL,
    tinggi_fundus VARCHAR(50) NOT NULL,
    detak_jantung_janin VARCHAR(50) NOT NULL,
    tindakan TEXT NOT NULL,
    catatan TEXT NOT NULL,
    jadwal_kunjungan_berikutnya DATE NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    CONSTRAINT fk_kunjungan_ibu_hamil
        FOREIGN KEY (ibu_hamil_id) REFERENCES ibu_hamil(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
);
