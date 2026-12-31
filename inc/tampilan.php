<?php

function sedangDiAdmin()
{
    $skrip = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');
    return (bool) preg_match('#(?:^|/)admin/(?:index|form|pengguna)\.php$#', $skrip);
}

function renderTautanMenu($tautan, $skrip)
{
    foreach ($tautan as $alamat => $label) {
        $pola = '#(?:^|/)' . preg_quote($alamat, '#') . '$#';
        $aktif = (bool) preg_match($pola, $skrip);
        if (!$aktif && $alamat === 'admin/index.php') {
            $aktif = (bool) preg_match('#(?:^|/)admin/form\.php$#', $skrip);
        }
        $atribut = $aktif ? ' class="aktif" aria-current="page"' : '';
        echo '<a href="' . AKAR . $alamat . '"' . $atribut . '>' . $label . '</a>';
    }
}

function menu()
{
    $pengguna = penggunaAktif();
    $skrip = str_replace('\\', '/', $_SERVER['SCRIPT_NAME'] ?? '');

    renderTautanMenu(['index.php' => 'Lihat jadwal'], $skrip);

    if (!$pengguna) {
        renderTautanMenu(['masuk.php' => 'Masuk', 'daftar.php' => 'Daftar'], $skrip);
        return;
    }

    if ($pengguna['peran'] === 'admin') {
        echo '<div class="nav-admin-group" aria-label="Menu admin">';
        renderTautanMenu(['admin/index.php' => 'Kelola jadwal', 'admin/pengguna.php' => 'Pengguna'], $skrip);
        echo '</div>';
        echo '<span class="nav-divider" aria-hidden="true"></span>';
    }

    renderTautanMenu(['jadwal-saya.php' => 'Jadwal saya', 'akun.php' => 'Akun'], $skrip);

    echo '<form method="post" action="' . AKAR . 'keluar.php" data-confirm-logout>';
    echo inputCsrf();
    echo '<button>Keluar</button>';
    echo '</form>';
}

function kepala($judul, $kelasMain = 'wadah admin')
{
    $kabar = $_SESSION['kabar'] ?? '';
    unset($_SESSION['kabar']);
    $modeAdmin = sedangDiAdmin();
    $pengguna = penggunaAktif();
    $adalahAdmin = $pengguna && $pengguna['peran'] === 'admin';
    ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="robots" content="noindex">
  <title>TRUST | Training Schedule System - Badan Pengembangan Sumber Daya Manusia Daerah Provinsi Jawa Tengah</title>
  <link rel="icon" type="image/png" href="<?= AKAR ?>assets/img/logo-provinsi-jawa-tengah.png">
  <link rel="stylesheet" href="<?= AKAR ?>assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="<?= AKAR ?>assets/css/style.css">
</head>
<body>
<header class="admin-kepala<?= $modeAdmin ? ' is-admin-mode' : '' ?>">
  <div class="wadah">
    <div class="kepala-merek">
      <a class="merek" href="<?= AKAR ?>index.php">
        <img class="hero-brand-logo" src="<?= AKAR ?>assets/img/logo-provinsi-jawa-tengah.png" alt="Logo Provinsi Jawa Tengah">
        <span class="hero-brand-divider" aria-hidden="true"></span>
        <span class="hero-brand-text">
          <span class="hero-brand-label-row">
            <span class="hero-brand-label">Jadwal Pelatihan</span>
            <?php if ($adalahAdmin): ?>
              <span class="nav-admin-badge">Mode admin</span>
            <?php endif ?>
          </span>
          <span class="hero-brand-name"><?= e(NAMA_INSTANSI) ?></span>
        </span>
      </a>
    </div>
    <nav class="menu" aria-label="Akun"><?php menu() ?></nav>
  </div>
</header>
<main class="<?= e($kelasMain) ?>">
<?php if ($kabar): ?>
  <p class="kabar" role="status"><?= e($kabar) ?></p>
<?php endif;
}

function modalKeluar()
{
    if (!penggunaAktif()) {
        return;
    }
    ?>
<dialog class="logout-dialog" id="logout-dialog" aria-labelledby="logout-dialog-title" aria-describedby="logout-dialog-desc">
  <div class="logout-dialog-box">
    <h2 class="logout-dialog-title" id="logout-dialog-title">Keluar dari akun?</h2>
    <p class="logout-dialog-desc" id="logout-dialog-desc">Anda akan keluar dari sesi saat ini dan perlu masuk kembali untuk mengakses akun.</p>
    <div class="logout-dialog-actions">
      <button type="button" class="tombol" id="logout-cancel">Batal</button>
      <button type="button" class="tombol utama" id="logout-confirm">Ya, keluar</button>
    </div>
  </div>
</dialog>
<script>
(function () {
  var dlg = document.getElementById('logout-dialog');
  if (!dlg || !dlg.showModal) return;
  var pending = null;
  document.addEventListener('submit', function (e) {
    var form = e.target.closest('form[data-confirm-logout]');
    if (!form) return;
    e.preventDefault();
    pending = form;
    dlg.showModal();
  });
  document.getElementById('logout-cancel').addEventListener('click', function () {
    pending = null;
    dlg.close();
  });
  document.getElementById('logout-confirm').addEventListener('click', function () {
    var target = pending;
    pending = null;
    dlg.close();
    if (target) target.submit();
  });
  dlg.addEventListener('click', function (e) {
    if (e.target === dlg) {
      pending = null;
      dlg.close();
    }
  });
  dlg.addEventListener('cancel', function () {
    pending = null;
  });
})();
</script>
<?php
}

function kaki()
{
    echo '</main>';
    echo '<script>';
    echo "document.querySelectorAll('.auth-sandi-tombol').forEach(function(b){var i=document.getElementById(b.getAttribute('aria-controls'));if(!i)return;var w=b.closest('.auth-sandi');function sync(){var ada=i.value.length>0;b.hidden=!ada;if(w)w.classList.toggle('berisi',ada);if(!ada){i.type='password';b.setAttribute('aria-pressed','false');b.setAttribute('aria-label','Tampilkan kata sandi');b.textContent='Lihat';}}b.addEventListener('click',function(){var t=i.type==='password';i.type=t?'text':'password';b.setAttribute('aria-pressed',String(t));b.setAttribute('aria-label',t?'Sembunyikan kata sandi':'Tampilkan kata sandi');b.textContent=t?'Sembunyikan':'Lihat';});i.addEventListener('input',sync);window.addEventListener('pageshow',sync);sync();});";
    echo '</script>';
    modalKeluar();
    echo '</body></html>';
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
