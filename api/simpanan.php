<?php
require __DIR__ . '/../inc/sesi.php';

if (!adaKiriman()) {
    kirimJson(['galat' => 'Gunakan POST.'], 405);
}

$saya = penggunaAktif();
if (!$saya) {
    kirimJson(['galat' => 'Masuk dulu.'], 401);
}

$idPelatihan = (int) dariPost('id');

if (dariPost('simpan') === '1') {
    if (!kueri('SELECT 1 FROM pelatihan WHERE id = ?', [$idPelatihan])->fetch()) {
        kirimJson(['galat' => 'Pelatihan tidak ditemukan.'], 404);
    }
    kueri('INSERT IGNORE INTO simpanan (pengguna_id, pelatihan_id) VALUES (?, ?)', [$saya['id'], $idPelatihan]);
} else {
    kueri('DELETE FROM simpanan WHERE pengguna_id = ? AND pelatihan_id = ?', [$saya['id'], $idPelatihan]);
}

kirimJson(['ok' => true]);
