-- ============================================================
-- SISTEM INFORMASI PERCETAKAN
-- Database sesuai ERD pada soal Quiz PBWL Lanjutan (halaman 1)
-- Jalankan seluruh query ini melalui tab SQL di phpMyAdmin.
-- ============================================================

CREATE DATABASE IF NOT EXISTS percetakan_db
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE percetakan_db;

CREATE TABLE IF NOT EXISTS tb_pelanggan (
  pel_id INT(11) NOT NULL AUTO_INCREMENT,
  pel_nama VARCHAR(100) NOT NULL,
  pel_alamat TEXT NOT NULL,
  pel_hp VARCHAR(30) NOT NULL,
  PRIMARY KEY (pel_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_layanan (
  lay_id INT(11) NOT NULL AUTO_INCREMENT,
  lay_jenis VARCHAR(100) NOT NULL,
  lay_harga INT(11) NOT NULL,
  PRIMARY KEY (lay_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_users (
  user_id INT(11) NOT NULL AUTO_INCREMENT,
  user_name VARCHAR(50) NOT NULL,
  user_password VARCHAR(256) NOT NULL,
  user_namalengkap VARCHAR(100) NOT NULL,
  user_aktif TINYINT(3) NOT NULL DEFAULT 1,
  PRIMARY KEY (user_id),
  UNIQUE KEY uq_tb_users_user_name (user_name)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS tb_transaksi (
  trans_id INT(11) NOT NULL AUTO_INCREMENT,
  trans_id_pelanggan INT(11) NOT NULL,
  trans_id_layanan INT(11) NOT NULL,
  trans_tgl_masuk DATE NOT NULL,
  trans_tgl_selesai DATE NOT NULL,
  trans_berat INT(11) NOT NULL,
  trans_total INT(11) NOT NULL,
  PRIMARY KEY (trans_id),
  KEY idx_transaksi_pelanggan (trans_id_pelanggan),
  KEY idx_transaksi_layanan (trans_id_layanan),
  CONSTRAINT fk_transaksi_pelanggan FOREIGN KEY (trans_id_pelanggan)
    REFERENCES tb_pelanggan (pel_id) ON UPDATE CASCADE ON DELETE RESTRICT,
  CONSTRAINT fk_transaksi_layanan FOREIGN KEY (trans_id_layanan)
    REFERENCES tb_layanan (lay_id) ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Akun administrator awal:
-- Username: admin
-- Password: admin12345
-- Password disimpan menggunakan bcrypt, bukan teks biasa.
INSERT INTO tb_users (user_name, user_password, user_namalengkap, user_aktif)
VALUES ('admin', '$2y$12$hWbyHrULezpnAwdJHB5Z.OTerWuGX.xzsiqhCoXjdHFPCVY4m.bz.', 'Administrator', 1)
ON DUPLICATE KEY UPDATE
  user_namalengkap = VALUES(user_namalengkap),
  user_aktif = VALUES(user_aktif);

-- Contoh data layanan (opsional). Hapus tanda komentar jika ingin mengisinya.
-- INSERT INTO tb_layanan (lay_jenis, lay_harga) VALUES
-- ('Cetak Dokumen A4 Hitam Putih', 500),
-- ('Cetak Dokumen A4 Berwarna', 1500),
-- ('Cetak Foto 4R', 2500),
-- ('Cetak Brosur A5', 1200),
-- ('Cetak Poster A3', 8000);
