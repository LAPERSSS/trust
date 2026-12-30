<?php

function menu()
{
    $pengguna = penggunaAktif();

    if (!$pengguna) {
        $tautan = ['masuk.php' => 'Masuk', 'daftar.php' => 'Daftar'];
    } else {
        $tautan = ['jadwal-saya.php' => 'Jadwal saya', 'akun.php' => 'Akun'];
        if ($pengguna['peran'] === 'admin') {
            $tautan = ['admin/index.php' => 'Kelola jadwal', 'admin/pengguna.php' => 'Pengguna'] + $tautan;
        }
    }

    foreach ($tautan as $alamat => $label) {
        echo '<a href="' . AKAR . $alamat . '">' . $label . '</a>';
    }

    if ($pengguna) {
        echo '<form method="post" action="' . AKAR . 'keluar.php">';
        echo inputCsrf();
        echo '<button>Keluar</button>';
        echo '</form>';
    }
}

function kepala($judul)
{
    $kabar = $_SESSION['kabar'] ?? '';
    unset($_SESSION['kabar']);
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title><?= e($judul) ?> - TRUST</title>
  <link rel="stylesheet" href="<?= AKAR ?>assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="<?= AKAR ?>assets/css/style.css">
</head>
<body>
<header class="admin-kepala">
  <div class="wadah">
    <strong>TRUST (prototipe)</strong>
    <a href="<?= AKAR ?>index.php">Lihat jadwal</a>
    <nav class="menu" aria-label="Akun"><?php menu() ?></nav>
  </div>
</header>
<main class="wadah admin">
<?php if ($kabar): ?>
  <p class="kabar" role="status"><?= e($kabar) ?></p>
<?php endif;
}

function kaki()
{
    echo '</main></body></html>';
}

function tampilkanGalat($galat)
{
    if (!$galat) {
        return;
    }

    echo '<div class="galat" role="alert"><ul>';
    foreach ($galat as $pesan) {
        echo '<li>' . e($pesan) . '</li>';
    }
    echo '</ul></div>';
}
