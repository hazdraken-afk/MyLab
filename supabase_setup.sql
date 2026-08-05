-- PostgreSQL Schema for MyLab on Supabase

-- Drop existing tables if they exist
DROP TABLE IF EXISTS penilaian CASCADE;
DROP TABLE IF EXISTS tempahan CASCADE;
DROP TABLE IF EXISTS pengguna CASCADE;
DROP TABLE IF EXISTS bilik CASCADE;

-- 1. Table: pengguna
CREATE TABLE pengguna (
  nama_pemohon   VARCHAR(100) NOT NULL,
  email          VARCHAR(100) NOT NULL,
  no_telefon     VARCHAR(15)  NOT NULL,
  kata_laluan    VARCHAR(255) NOT NULL,
  peranan        VARCHAR(20) NOT NULL DEFAULT 'pensyarah' CHECK (peranan IN ('pensyarah','admin')),
  PRIMARY KEY (email)
);

-- 2. Table: bilik
CREATE TABLE bilik (
    id_bilik SERIAL PRIMARY KEY,
    nama_bilik VARCHAR(100) NOT NULL UNIQUE,
    kapasiti INT NOT NULL DEFAULT 10,
    gambar VARCHAR(255) DEFAULT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'aktif' CHECK (status IN ('aktif', 'tidak aktif'))
);

-- 3. Table: tempahan
CREATE TABLE tempahan (
  id_tempahan      SERIAL PRIMARY KEY,
  email            VARCHAR(100) NOT NULL,
  nama_bilik       VARCHAR(50) NOT NULL,
  tarikh_tempahan  DATE        NOT NULL,
  masa_mula        TIME        NOT NULL,
  masa_tamat       TIME        NOT NULL,
  status           VARCHAR(20) NOT NULL DEFAULT 'menunggu' CHECK (status IN ('menunggu','diluluskan','ditolak')),
  FOREIGN KEY (email) REFERENCES pengguna(email) ON DELETE CASCADE ON UPDATE CASCADE
);

-- 4. Table: penilaian
CREATE TABLE penilaian (
  id_penilaian SERIAL PRIMARY KEY,
  id_tempahan INT NOT NULL,
  rating INT NOT NULL,
  komen TEXT,
  tarikh_penilaian TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_tempahan) REFERENCES tempahan(id_tempahan) ON DELETE CASCADE
);

-- Insert Default Data
INSERT INTO pengguna (nama_pemohon, email, no_telefon, kata_laluan, peranan) VALUES 
('Pentadbir Sistem', 'admin@kvkangar.edu.my', '0100000000', 'Admin123', 'admin'),
('Ahmad Haziq bin Razali', 'haziq@kvkangar.edu.my', '0123456789', 'password123', 'pensyarah'),
('Nurul Ain binti Zakaria', 'ain@kvkangar.edu.my', '0134567890', 'password123', 'pensyarah');

INSERT INTO bilik (nama_bilik, kapasiti) VALUES 
('Bilik Perbincangan A', 10), 
('Bilik Perbincangan B', 10), 
('Ruang Belajar 1', 10), 
('Makmal Komputer', 10);
