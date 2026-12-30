<?php
require __DIR__ . '/inc/sesi.php';

$saya = wajibMasuk();
$galat = [];

if (adaKiriman()) {
    $galat = periksaSandiBaru(dariPost('sandi'), dariPost('ulang'));
    if (!password_verify(dariPost('lama'), $saya['sandi'])) {
        $galat[] = 'Kata sandi lama salah.';
    }

    if (!$galat) {
        $hash = password_hash(dariPost('sandi'), PASSWORD_BCRYPT);
        kueri('UPDATE pengguna SET sandi = ? WHERE id = ?', [$hash, $saya['id']]);

        mulaiSesi($saya['id'], $hash);
        beriKabar('Kata sandi diganti. Perangkat lain otomatis keluar.');
        alihkan('akun.php');
    }
}

kepala('Akun');
?>
<div class="admin-atas"><h1><?= e($saya['nama']) ?></h1></div>
<p>Username <strong><?= e($saya['username']) ?></strong>, masuk sebagai <?= $saya['peran'] ?>.</p>

<h2 class="sub">Ganti kata sandi</h2>
<?php tampilkanGalat($galat) ?>

<form method="post" class="isian sempit">
  <?= inputCsrf() ?>
  <div>
    <label for="lama">Kata sandi lama</label>
    <input type="password" id="lama" name="lama" autocomplete="current-password" required>
  </div>
  <div>
    <label for="sandi">Kata sandi baru (minimal 10 karakter)</label>
    <input type="password" id="sandi" name="sandi" minlength="10" maxlength="72" autocomplete="new-password" required>
  </div>
  <div>
    <label for="ulang">Ulangi kata sandi baru</label>
    <input type="password" id="ulang" name="ulang" autocomplete="new-password" required>
  </div>
  <div class="aksi"><button class="tombol utama">Ganti kata sandi</button></div>
</form>
<?php kaki() ?>
