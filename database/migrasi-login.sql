-- Hanya untuk yang sudah memasang versi tanpa login, jalankan sekali saja
USE trust;
SET NAMES utf8mb4;
ALTER TABLE pengguna
  ADD COLUMN nama  VARCHAR(100) NOT NULL DEFAULT '' AFTER id,
  ADD COLUMN peran ENUM('admin','user') NOT NULL DEFAULT 'user',
  ADD COLUMN dibuat TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

UPDATE pengguna SET peran = 'admin', nama = username;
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
