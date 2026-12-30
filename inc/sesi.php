<?php
require_once __DIR__ . '/fungsi.php';
require_once __DIR__ . '/tampilan.php';

$pakaiHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';

session_name('trust_sesi');
session_set_cookie_params([
    'httponly' => true,
    'samesite' => 'Lax',
    'secure' => $pakaiHttps,
]);
session_start();

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

$diFolderAdmin = basename(dirname($_SERVER['SCRIPT_NAME'])) === 'admin';
define('AKAR', $diFolderAdmin ? '../' : '');

if (adaKiriman() && !hash_equals($_SESSION['csrf'], dariPost('csrf'))) {
    http_response_code(403);
    exit('Sesi halaman sudah kedaluwarsa. Kembali, muat ulang, lalu coba lagi.');
}

function adaKiriman()
{
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

function inputCsrf()
{
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function alihkan($tujuan)
{
    header("Location: $tujuan");
    exit;
}

function beriKabar($pesan)
{
    $_SESSION['kabar'] = $pesan;
}

function penggunaAktif()
{
    if (empty($_SESSION['pengguna_id'])) {
        return null;
    }

    $pengguna = kueri('SELECT * FROM pengguna WHERE id = ?', [$_SESSION['pengguna_id']])->fetch();
    if (!$pengguna) {
        return null;
    }

    // Kalau kata sandi diganti, sesi lama di perangkat lain ikut gugur
    if (!hash_equals(sidikSandi($pengguna['sandi']), $_SESSION['sidik_sandi'] ?? '')) {
        return null;
    }

    return $pengguna;
}

function sidikSandi($hashSandi)
{
    return hash('sha256', $hashSandi);
}

function mulaiSesi($id, $hashSandi)
{
    session_regenerate_id(true);
    $_SESSION['pengguna_id'] = $id;
    $_SESSION['sidik_sandi'] = sidikSandi($hashSandi);
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

function adaAdmin()
{
    return kueri("SELECT 1 FROM pengguna WHERE peran = 'admin' LIMIT 1")->fetch() !== false;
}

// Mencegah ?lanjut= dipakai untuk mengarahkan orang ke situs lain
function tujuanAman($tujuan)
{
    $pola = '~^(index|jadwal-saya|akun|admin/(index|form|pengguna))\.php(\?[\w=&-]*)?$~D';
    return preg_match($pola, $tujuan) ? $tujuan : '';
}

function wajibMasuk()
{
    $pengguna = penggunaAktif();
    if ($pengguna) {
        return $pengguna;
    }

    $halamanIni = basename($_SERVER['SCRIPT_NAME']);
    if (AKAR) {
        $halamanIni = 'admin/' . $halamanIni;
    }
    if (!empty($_SERVER['QUERY_STRING'])) {
        $halamanIni .= '?' . $_SERVER['QUERY_STRING'];
    }

    alihkan(AKAR . 'masuk.php?lanjut=' . urlencode(tujuanAman($halamanIni)));
}

function wajibAdmin()
{
    $pengguna = wajibMasuk();
    if ($pengguna['peran'] === 'admin') {
        return $pengguna;
    }

    http_response_code(403);
    kepala('Khusus admin');
    echo '<h1>Halaman ini khusus admin</h1>';
    echo '<p>Akunmu terdaftar sebagai user. <a href="' . AKAR . 'index.php">Kembali ke jadwal</a></p>';
    kaki();
    exit;
}

function periksaSandiBaru($sandi, $ulang)
{
    $galat = [];

    if (strlen($sandi) < 10) {
        $galat[] = 'Kata sandi minimal 10 karakter.';
    }
    // bcrypt mengabaikan karakter setelah byte ke-72
    if (strlen($sandi) > 72) {
        $galat[] = 'Kata sandi maksimal 72 karakter.';
    }
    if ($sandi !== $ulang) {
        $galat[] = 'Kedua kata sandi tidak sama.';
    }

    return $galat;
}
