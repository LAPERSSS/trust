<?php
require __DIR__ . '/../inc/fungsi.php';

$id = dariGet('id');
$cari = dariGet('q');
$mulai = dariGet('mulai');
$selesai = dariGet('selesai');

if ($id !== '') {
    $pelatihan = kueri(SQL_PELATIHAN . 'WHERE p.id = ?', [(int) $id])->fetch();
    if (!$pelatihan) {
        kirimJson(['galat' => 'Pelatihan tidak ditemukan.'], 404);
    }
    kirimJson(['data' => [$pelatihan]]);
}

if ($cari !== '') {
    $syarat = [];
    $parameter = [];
    $daftarKata = array_slice(preg_split('/\s+/', $cari), 0, 8);

    foreach ($daftarKata as $kata) {
        $syarat[] = "CONCAT_WS(' ', p.nama, p.lokasi, j.nama) LIKE ?";
        $parameter[] = polaLike($kata);
    }

    $sql = SQL_PELATIHAN . 'WHERE ' . implode(' AND ', $syarat) . ' ORDER BY p.mulai DESC, p.id LIMIT 100';
    kirimJson(['data' => kueri($sql, $parameter)->fetchAll()]);
}

if (!tanggalValid($mulai) || !tanggalValid($selesai) || $selesai < $mulai) {
    kirimJson(['galat' => 'Rentang tanggal tidak valid.'], 400);
}

$sql = SQL_PELATIHAN . 'WHERE p.mulai <= ? AND p.selesai >= ? ORDER BY p.mulai, p.selesai, p.id';
kirimJson(['data' => kueri($sql, [$selesai, $mulai])->fetchAll()]);
