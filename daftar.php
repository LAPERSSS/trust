<?php
require __DIR__ . '/inc/sesi.php';

if (penggunaAktif()) {
    alihkan('index.php');
}

$lanjut = tujuanAman(dariGet('lanjut'));
$adminPertama = !adaAdmin();
$dariServerSendiri = in_array($_SERVER['REMOTE_ADDR'], ['127.0.0.1', '::1'], true);

// Akun pertama otomatis jadi admin, jadi jangan sampai orang luar yang membuatnya
if ($adminPertama && !$dariServerSendiri) {
    http_response_code(503);
    kepala('Belum siap');
    echo '<h1>Situs belum siap</h1>';
    echo '<p>Admin pertama harus dibuat dulu lewat <code>localhost</code> di komputer server.</p>';
    kaki();
    exit;
}

$galat = [];
$nama = trim(dariPost('nama'));
$username = trim(dariPost('username'));

if (adaKiriman()) {
    if ($nama === '' || mb_strlen($nama) > 100) {
        $galat[] = 'Isi nama lengkap, maksimal 100 karakter.';
    }
    if (!preg_match('/^[A-Za-z0-9._-]{3,50}$/D', $username)) {
        $galat[] = 'Username 3–50 karakter: huruf, angka, titik, garis bawah, atau strip.';
    }
    if (kueri('SELECT 1 FROM pengguna WHERE username = ?', [$username])->fetch()) {
        $galat[] = 'Username itu sudah dipakai. Pilih yang lain.';
    }
    $galat = array_merge($galat, periksaSandiBaru(dariPost('sandi'), dariPost('ulang')));

    if (!$galat) {
        $hash = password_hash(dariPost('sandi'), PASSWORD_BCRYPT);
        $peran = $adminPertama ? 'admin' : 'user';

        kueri(
            'INSERT INTO pengguna (nama, username, sandi, peran) VALUES (?, ?, ?, ?)',
            [$nama, $username, $hash, $peran]
        );
        mulaiSesi(db()->lastInsertId(), $hash);

        if ($lanjut) {
            alihkan($lanjut);
        }
        alihkan($adminPertama ? 'admin/index.php' : 'index.php');
    }
}

$judul = $adminPertama ? 'Buat admin pertama' : 'Daftar akun';
kepala($judul, 'auth-halaman');
?>
<section class="auth-kartu" aria-labelledby="auth-judul">
  <h1 class="auth-judul" id="auth-judul"><?= $judul ?></h1>
  <p class="auth-sub">Buat akun untuk mengakses jadwal pelatihan.</p>
  <?php tampilkanGalat($galat) ?>

  <form method="post" class="auth-form">
    <?= inputCsrf() ?>
    <div class="auth-bidang">
      <label for="nama">Nama lengkap</label>
      <input id="nama" name="nama" value="<?= e($nama) ?>" maxlength="100" autocomplete="name" required autofocus>
    </div>
    <div class="auth-bidang">
      <label for="username">Username</label>
      <input id="username" name="username" value="<?= e($username) ?>" maxlength="50"
             autocomplete="username" autocapitalize="none" required>
    </div>
    <div class="auth-bidang">
      <label for="sandi">Kata sandi</label>
      <div class="auth-sandi">
        <input type="password" id="sandi" name="sandi" minlength="10" maxlength="72"
               autocomplete="new-password" aria-describedby="petunjuk-sandi" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="sandi"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
      <p class="petunjuk" id="petunjuk-sandi">Minimal 10 karakter.</p>
    </div>
    <div class="auth-bidang">
      <label for="ulang">Ulangi kata sandi</label>
      <div class="auth-sandi">
        <input type="password" id="ulang" name="ulang" autocomplete="new-password" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="ulang"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
    </div>
    <button class="auth-tombol"><?= $adminPertama ? 'Buat admin' : 'Daftar' ?></button>
  </form>
  <?php if (!$adminPertama): ?>
  <p class="auth-alih">Sudah punya akun? <a href="masuk.php">Masuk</a></p>
  <?php endif ?>
</section>
<?php kaki() ?>
