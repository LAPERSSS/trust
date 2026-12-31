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

kepala('Akun', 'auth-halaman');
?>
<section class="auth-kartu auth-kartu--akun" aria-labelledby="akun-nama">
  <div class="auth-akun-header">
    <h1 class="auth-akun-nama" id="akun-nama"><?= e($saya['nama']) ?></h1>
    <p class="auth-akun-meta">
      <span>Username <strong><?= e($saya['username']) ?></strong></span>
      <span class="auth-role-badge<?= $saya['peran'] === 'admin' ? ' is-admin' : '' ?>"><?= e(ucfirst($saya['peran'])) ?></span>
    </p>
  </div>

  <hr class="auth-divider">

  <h2 class="auth-section-title">Ganti kata sandi</h2>
  <?php tampilkanGalat($galat) ?>

  <form method="post" class="auth-form">
    <?= inputCsrf() ?>
    <div class="auth-bidang">
      <label for="lama">Kata sandi lama</label>
      <div class="auth-sandi">
        <input type="password" id="lama" name="lama" autocomplete="current-password" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="lama"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
    </div>
    <div class="auth-bidang">
      <label for="sandi">Kata sandi baru</label>
      <div class="auth-sandi">
        <input type="password" id="sandi" name="sandi" minlength="10" maxlength="72"
               autocomplete="new-password" aria-describedby="petunjuk-sandi" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="sandi"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
      <p class="petunjuk" id="petunjuk-sandi">Minimal 10 karakter.</p>
    </div>
    <div class="auth-bidang">
      <label for="ulang">Ulangi kata sandi baru</label>
      <div class="auth-sandi">
        <input type="password" id="ulang" name="ulang" autocomplete="new-password" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="ulang"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
    </div>
    <button class="auth-tombol">Ganti kata sandi</button>
  </form>
</section>
<?php kaki() ?>
