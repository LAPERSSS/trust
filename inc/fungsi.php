<?php
require __DIR__ . '/config.php';
date_default_timezone_set('Asia/Jakarta');

const PENYELENGGARA = [
    'bpsdmd' => 'BPSDMD',
    'kabkota' => 'Kabupaten/Kota',
];

const NAMA_BULAN = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

const NAMA_HARI = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];

const SQL_PELATIHAN = '
    SELECT p.id, p.nama, p.jenis_id, j.nama AS jenis, j.warna, p.penyelenggara,
           p.mulai, p.selesai, p.peserta, p.lokasi, p.keterangan
    FROM pelatihan p
    JOIN jenis j ON j.id = p.jenis_id
';

// URL seperti /index.php/a/a/a harus 404, bukan tampil tanpa CSS
if (!empty($_SERVER['PATH_INFO'])) {
    http_response_code(404);
    exit('404: halaman tidak ditemukan.');
}

function db()
{
    static $koneksi;

    if ($koneksi) {
        return $koneksi;
    }

    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $koneksi = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    } catch (PDOException $error) {
        error_log($error->getMessage());
        http_response_code(500);
        exit('Tidak bisa terhubung ke database. Cek apakah MySQL menyala, '
            . 'database/trust.sql sudah diimpor, dan inc/config.php sudah benar.');
    }

    return $koneksi;
}

function kueri($sql, $parameter = [])
{
    $statement = db()->prepare($sql);
    $statement->execute($parameter);

    return $statement;
}

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}

function dariGet($nama)
{
    $nilai = $_GET[$nama] ?? '';
    return is_string($nilai) ? trim($nilai) : '';
}

function dariPost($nama)
{
    $nilai = $_POST[$nama] ?? '';
    return is_string($nilai) ? $nilai : '';
}

function polaLike($kata)
{
    return '%' . addcslashes($kata, '%_\\') . '%';
}

function tanggalValid($tanggal)
{
    $hasil = DateTime::createFromFormat('!Y-m-d', $tanggal);
    return $hasil && $hasil->format('Y-m-d') === $tanggal;
}

function formatTanggal($tanggal, $pakaiTahun = true)
{
    $waktu = strtotime($tanggal);
    $hasil = date('j', $waktu) . ' ' . NAMA_BULAN[date('n', $waktu)];

    return $pakaiTahun ? $hasil . ' ' . date('Y', $waktu) : $hasil;
}

function namaHari($tanggal)
{
    return NAMA_HARI[date('w', strtotime($tanggal))];
}

function formatRentang($mulai, $selesai)
{
    if ($mulai === $selesai) {
        return formatTanggal($mulai);
    }

    $bulanSama = substr($mulai, 0, 7) === substr($selesai, 0, 7);
    if ($bulanSama) {
        return date('j', strtotime($mulai)) . '–' . formatTanggal($selesai);
    }

    $bedaTahun = substr($mulai, 0, 4) !== substr($selesai, 0, 4);
    return formatTanggal($mulai, $bedaTahun) . ' – ' . formatTanggal($selesai);
}

function berapaHariLagi($tanggal)
{
    $selisih = date_diff(date_create('today'), date_create($tanggal))->days;
    return $selisih === 1 ? 'besok' : "$selisih hari lagi";
}

function kirimJson($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}
