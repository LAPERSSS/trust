<?php
require __DIR__ . '/../inc/fungsi.php';

$tahun = (int) dariGet('tahun');
if ($tahun < 2000 || $tahun > 2100) {
    kirimJson(['galat' => 'Tahun tidak valid.'], 400);
}

$awalTahun = "$tahun-01-01";
$akhirTahun = "$tahun-12-31";
$jumlah = array_fill(1, 12, 0);

$daftar = kueri(
    'SELECT mulai, selesai FROM pelatihan WHERE mulai <= ? AND selesai >= ?',
    [$akhirTahun, $awalTahun]
);

foreach ($daftar as $pelatihan) {
    $bulanMulai = date('n', strtotime(max($pelatihan['mulai'], $awalTahun)));
    $bulanSelesai = date('n', strtotime(min($pelatihan['selesai'], $akhirTahun)));

    for ($bulan = $bulanMulai; $bulan <= $bulanSelesai; $bulan++) {
        $jumlah[$bulan]++;
    }
}

kirimJson(['data' => array_values($jumlah)]);
