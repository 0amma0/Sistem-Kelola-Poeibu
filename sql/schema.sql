-- PUIBU - Program Uang Iuran Bulanan
-- Import file ini di phpMyAdmin atau: mysql -u root -p < schema.sql

CREATE DATABASE IF NOT EXISTS puibu_kas CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE puibu_kas;

CREATE TABLE kelas (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kelas VARCHAR(50) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE siswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nis VARCHAR(20) NOT NULL UNIQUE,
  nama VARCHAR(100) NOT NULL,
  kelas_id INT NOT NULL,
  FOREIGN KEY (kelas_id) REFERENCES kelas(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  nama_tampilan VARCHAR(100) NOT NULL,
  role ENUM('bendahara','wali_kelas','siswa') NOT NULL,
  siswa_id INT NULL,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE SET NULL
) ENGINE=InnoDB;

CREATE TABLE pembayaran_iuran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  siswa_id INT NOT NULL,
  bulan TINYINT NOT NULL,
  tahun YEAR NOT NULL,
  jumlah DECIMAL(12,2) NOT NULL,
  tanggal_bayar DATE NOT NULL,
  keterangan VARCHAR(255) DEFAULT '',
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  created_by INT NOT NULL,
  FOREIGN KEY (siswa_id) REFERENCES siswa(id) ON DELETE CASCADE,
  FOREIGN KEY (created_by) REFERENCES users(id),
  CONSTRAINT chk_bulan CHECK (bulan BETWEEN 1 AND 12),
  UNIQUE KEY uq_siswa_bulan_tahun (siswa_id, bulan, tahun)
) ENGINE=InnoDB;

CREATE TABLE audit_log (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  aksi VARCHAR(50) NOT NULL,
  tabel VARCHAR(50) NOT NULL,
  record_id INT NULL,
  detail TEXT,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB;

-- Data awal
INSERT INTO kelas (nama_kelas) VALUES ('X IPA 1'), ('XI IPS 2');

INSERT INTO siswa (nis, nama, kelas_id) VALUES
('2024001', 'Andi Pratama', 1),
('2024002', 'Budi Santoso', 1),
('2024003', 'Citra Dewi', 2);

-- Password untuk semua akun demo: password
-- Hash bcrypt dibuat dengan PHP password_hash('password', PASSWORD_DEFAULT)
INSERT INTO users (username, password_hash, nama_tampilan, role, siswa_id) VALUES
('bendahara', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Ibu Bendahara', 'bendahara', NULL),
('wali', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Pak Wali Kelas', 'wali_kelas', NULL),
('siswa', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'Andi Pratama', 'siswa', 1);

INSERT INTO pembayaran_iuran (siswa_id, bulan, tahun, jumlah, tanggal_bayar, keterangan, created_by) VALUES
(1, 1, 2026, 50000.00, '2026-01-05', 'Iuran Januari', 1),
(1, 2, 2026, 50000.00, '2026-02-03', 'Iuran Februari', 1);

INSERT INTO audit_log (user_id, aksi, tabel, record_id, detail) VALUES
(1, 'INSERT', 'pembayaran_iuran', 1, 'Data iuran awal (contoh)');
