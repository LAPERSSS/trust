-- Tambah kolom profil opsional pada tabel pengguna (tanpa menyentuh akun yang sudah ada)
ALTER TABLE pengguna
  ADD COLUMN jenis_kelamin ENUM('L', 'P') NULL DEFAULT NULL AFTER nama,
  ADD COLUMN tanggal_lahir DATE NULL DEFAULT NULL AFTER jenis_kelamin,
  ADD COLUMN nip VARCHAR(18) NULL DEFAULT NULL COMMENT '18-digit ASN NIP, digits only' AFTER tanggal_lahir;
