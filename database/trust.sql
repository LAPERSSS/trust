-- Awas: tabel lama dengan nama yang sama akan dihapus
CREATE DATABASE IF NOT EXISTS trust CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE trust;
SET NAMES utf8mb4;

DROP TABLE IF EXISTS simpanan;
DROP TABLE IF EXISTS percobaan_login;
DROP TABLE IF EXISTS pelatihan;
DROP TABLE IF EXISTS jenis;
DROP TABLE IF EXISTS pengguna;

CREATE TABLE jenis (
  id    TINYINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama  VARCHAR(60) NOT NULL UNIQUE,
  warna CHAR(7)     NOT NULL
) ENGINE=InnoDB;

CREATE TABLE pelatihan (
  id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama          VARCHAR(255) NOT NULL,
  jenis_id      TINYINT UNSIGNED NOT NULL,
  penyelenggara ENUM('bpsdmd','kabkota') NOT NULL DEFAULT 'bpsdmd',
  mulai         DATE NOT NULL,
  selesai       DATE NOT NULL,
  peserta       SMALLINT UNSIGNED NULL,
  lokasi        VARCHAR(100) NOT NULL DEFAULT '',
  keterangan    TEXT NULL,
  diubah        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  CONSTRAINT fk_jenis FOREIGN KEY (jenis_id) REFERENCES jenis(id),
  CONSTRAINT cek_tanggal CHECK (selesai >= mulai),
  INDEX idx_rentang (mulai, selesai)
) ENGINE=InnoDB;

CREATE TABLE pengguna (
  id            INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  nama          VARCHAR(100) NOT NULL DEFAULT '',
  jenis_kelamin ENUM('L', 'P') NULL DEFAULT NULL,
  tanggal_lahir DATE NULL DEFAULT NULL,
  nip           VARCHAR(18) NULL DEFAULT NULL COMMENT '18-digit ASN NIP, digits only',
  username      VARCHAR(50)  NOT NULL UNIQUE,
  sandi         VARCHAR(255) NOT NULL,
  peran         ENUM('admin','user') NOT NULL DEFAULT 'user',
  dibuat        TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE simpanan (
  pengguna_id  INT UNSIGNED NOT NULL,
  pelatihan_id INT UNSIGNED NOT NULL,
  PRIMARY KEY (pengguna_id, pelatihan_id),
  CONSTRAINT fk_simpan_pengguna  FOREIGN KEY (pengguna_id)  REFERENCES pengguna(id)  ON DELETE CASCADE,
  CONSTRAINT fk_simpan_pelatihan FOREIGN KEY (pelatihan_id) REFERENCES pelatihan(id) ON DELETE CASCADE
) ENGINE=InnoDB;
CREATE TABLE percobaan_login (
  id       INT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
  username VARCHAR(50) NOT NULL,
  ip       VARCHAR(45) NOT NULL,
  waktu    DATETIME    NOT NULL,
  INDEX idx_waktu (waktu)
) ENGINE=InnoDB;

INSERT INTO jenis (id, nama, warna) VALUES
 (1, 'Kepemimpinan',        '#B4414B'),
 (2, 'Dasar & fungsional',  '#1F7488'),
 (3, 'Teknis',              '#587313'),
 (4, 'Rekognisi (RPL)',     '#5A6270');

-- Dari situs lama, sebagian tanggal mulai masih perkiraan
INSERT INTO pelatihan (nama, jenis_id, penyelenggara, mulai, selesai, peserta, lokasi) VALUES
 ('Pelatihan Kepemimpinan Administrator Angkatan VII (APBD)', 1,'bpsdmd','2026-08-10','2026-12-11',40,'Muria'),
 ('Pelatihan Kepemimpinan Pengawas Angkatan X (BIP)', 1,'bpsdmd','2026-08-19','2026-12-16',40,'Sindoro'),
 ('Pelatihan Kepemimpinan Administrator Angkatan VIII (BIP)', 1,'bpsdmd','2026-08-21','2026-12-18',45,'Muria'),
 ('Local Government Leadership Training (LGLT) Tahun 2026', 1,'bpsdmd','2026-11-09','2026-12-08',68,'Virtual'),
 ('Pelatihan Dasar bagi ASN di Satuan Polisi Pamong Praja Angkatan I Kabupaten Barito Utara', 2,'bpsdmd','2026-11-23','2026-12-10',23,'Sindoro'),
 ('Pelatihan Dasar bagi ASN di Satuan Polisi Pamong Praja Angkatan II Kabupaten Barito Utara', 2,'bpsdmd','2026-11-30','2026-12-17',22,'Sindoro'),
 ('Pelatihan bagi Calon Kepala Perpustakaan Sekolah Tahun 2026', 2,'bpsdmd','2026-11-16','2026-12-08',40,'E-learning'),
 ('Workshop Master Trainer Design Thinking Tahun 2026', 2,'bpsdmd','2026-11-30','2026-12-04',20,'E-learning'),
 ('Pelatihan Pendidikan Inklusif bagi Guru Jenjang SMA/SMK Angkatan IV', 2,'bpsdmd','2026-11-26','2026-12-03',30,'Sumbing'),
 ('Orientasi Pengenalan Nilai dan Etika Instansi Pemerintah bagi PPPK Provinsi Jawa Tengah', 2,'bpsdmd','2026-11-30','2026-12-02',NULL,''),
 ('Pelatihan Teknis Manajemen Risiko e-Learning Pola BIP', 3,'bpsdmd','2026-11-25','2026-12-07',40,'Online'),
 ('Pelatihan Teknis Peningkatan Kapasitas Kerja ASN', 3,'bpsdmd','2026-12-04','2026-12-05',NULL,''),
 ('Rekognisi Pembelajaran Lampau Jabatan Administrator Transformasional Angkatan II Kabupaten Boyolali', 4,'kabkota','2026-11-25','2026-12-08',NULL,'Boyolali'),
 ('Rekognisi Pembelajaran Lampau Jabatan Pengawas Non Transformasional Angkatan II Kabupaten Boyolali', 4,'kabkota','2026-11-25','2026-12-08',NULL,'Boyolali'),
 ('Rekognisi Pembelajaran Lampau Jabatan Pengawas Transformasional Angkatan I Kabupaten Boyolali', 4,'kabkota','2026-11-20','2026-12-03',NULL,'Boyolali'),
 ('Rekognisi Pembelajaran Lampau Jabatan Pengawas Non Transformasional Angkatan I Kabupaten Boyolali', 4,'kabkota','2026-11-20','2026-12-03',NULL,'Boyolali');

-- Data rekaan untuk uji coba
INSERT INTO pelatihan (nama, jenis_id, penyelenggara, mulai, selesai, peserta, lokasi, keterangan) VALUES
 ('[Contoh] Pelatihan Teknis Pengelolaan Arsip Digital', 3,'bpsdmd','2027-01-05','2027-01-08',30,'Sumbing','Data rekaan untuk uji coba.'),
 ('[Contoh] Pelatihan Dasar CPNS Angkatan I', 2,'bpsdmd','2027-01-11','2027-02-19',40,'Sindoro','Data rekaan untuk uji coba.'),
 ('[Contoh] Pelatihan Teknis Pelayanan Publik', 3,'kabkota','2027-01-18','2027-01-22',35,'Kendal','Data rekaan untuk uji coba.'),
 ('[Contoh] Pelatihan Kepemimpinan Pengawas Angkatan I', 1,'bpsdmd','2027-01-25','2027-05-07',40,'Muria','Data rekaan untuk uji coba.'),
 ('[Contoh] Rekognisi Pembelajaran Lampau Jabatan Pengawas', 4,'kabkota','2027-02-08','2027-02-19',25,'Boyolali','Data rekaan untuk uji coba.');
