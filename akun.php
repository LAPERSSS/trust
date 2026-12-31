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

// Kolom profil opsional untuk integrasi skema/registrasi berikutnya:
// foto (path relatif), jenis_kelamin ('L'|'P'), tanggal_lahir ('Y-m-d'), nip (18 digit).
$foto = trim((string) ($saya['foto'] ?? ''));
$namaLengkap = trim((string) ($saya['nama'] ?? ''));
$jenisKelaminKode = trim((string) ($saya['jenis_kelamin'] ?? ''));
$tanggalLahirMentah = trim((string) ($saya['tanggal_lahir'] ?? ''));
$nip = trim((string) ($saya['nip'] ?? ''));

$sumberInisial = $namaLengkap !== '' ? $namaLengkap : (string) ($saya['username'] ?? '');
$kataInisial = preg_split('/\s+/', trim($sumberInisial), -1, PREG_SPLIT_NO_EMPTY);
if (count($kataInisial) >= 2) {
    $inisial = mb_substr($kataInisial[0], 0, 1) . mb_substr($kataInisial[1], 0, 1);
} elseif (count($kataInisial) === 1) {
    $inisial = mb_substr($kataInisial[0], 0, 2);
} else {
    $inisial = '?';
}
$inisial = mb_strtoupper($inisial, 'UTF-8');

if ($jenisKelaminKode === 'L') {
    $jenisKelaminTeks = 'Laki-laki';
} elseif ($jenisKelaminKode === 'P') {
    $jenisKelaminTeks = 'Perempuan';
} else {
    $jenisKelaminTeks = $jenisKelaminKode;
}

$tanggalLahirTeks = '';
if ($tanggalLahirMentah !== '') {
    $tglObj = DateTimeImmutable::createFromFormat('Y-m-d', $tanggalLahirMentah);
    if ($tglObj && $tglObj->format('Y-m-d') === $tanggalLahirMentah) {
        $bulanId = [
            1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
            'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
        ];
        $tanggalLahirTeks = (int) $tglObj->format('j') . ' ' . $bulanId[(int) $tglObj->format('n')] . ' ' . $tglObj->format('Y');
    }
}

$tabSandi = !empty($galat) || dariGet('tab') === 'sandi';

kepala('Akun', 'wadah admin account-page');
?>
<div class="account-page-header">
  <div class="account-page-title-row">
    <h1 class="account-page-title">Profil akun</h1>
    <span class="auth-role-badge<?= $saya['peran'] === 'admin' ? ' is-admin' : '' ?>"><?= e(ucfirst($saya['peran'])) ?></span>
  </div>
  <p class="account-page-sub">Kelola informasi profil dan keamanan kata sandi Anda.</p>
</div>

<div class="account-layout">
  <aside class="account-sidebar">
    <div class="account-tabs" role="tablist" aria-label="Bagian akun">
      <button type="button" class="account-tab" role="tab" id="tab-profil"
              aria-controls="panel-profil" aria-selected="<?= $tabSandi ? 'false' : 'true' ?>"
              tabindex="<?= $tabSandi ? '-1' : '0' ?>">Profil</button>
      <button type="button" class="account-tab" role="tab" id="tab-sandi"
              aria-controls="panel-sandi" aria-selected="<?= $tabSandi ? 'true' : 'false' ?>"
              tabindex="<?= $tabSandi ? '0' : '-1' ?>">Ubah kata sandi</button>
    </div>
  </aside>

  <section class="account-main-card">
    <div class="account-panel" role="tabpanel" id="panel-profil" aria-labelledby="tab-profil"<?= $tabSandi ? ' hidden' : '' ?>>
      <div class="account-panel-head">
        <h2 class="account-panel-title">Informasi profil</h2>
        <p class="account-panel-note">Data akun Anda ditampilkan dalam mode baca-saja.</p>
      </div>
      <div class="account-profile">
    <div class="account-photo">
      <?php if ($foto !== ''): ?>
        <?php // Validasi path/prefix direktori unggahan dapat ditambahkan di sini saat fitur foto aktif. ?>
        <img src="<?= e($foto) ?>" alt="Foto profil" class="account-photo-img">
      <?php else: ?>
        <span class="account-photo-initials" aria-label="Inisial profil"><?= e($inisial) ?></span>
      <?php endif ?>
    </div>

    <dl class="account-details">
      <div class="account-detail-row">
        <dt>Username</dt>
        <dd><?= e($saya['username']) ?></dd>
      </div>
      <div class="account-detail-row">
        <dt>Nama lengkap</dt>
        <dd><?= $namaLengkap !== '' ? e($namaLengkap) : '<span class="account-empty">Belum diisi</span>' ?></dd>
      </div>
      <div class="account-detail-row">
        <dt>Jenis kelamin</dt>
        <dd><?= $jenisKelaminTeks !== '' ? e($jenisKelaminTeks) : '<span class="account-empty">Belum diisi</span>' ?></dd>
      </div>
      <div class="account-detail-row">
        <dt>Tanggal lahir</dt>
        <dd><?= $tanggalLahirTeks !== '' ? e($tanggalLahirTeks) : '<span class="account-empty">Belum diisi</span>' ?></dd>
      </div>
      <div class="account-detail-row">
        <dt>NIP</dt>
        <dd><?= $nip !== '' ? '<span class="account-nip">' . e($nip) . '</span>' : '<span class="account-empty">Belum diisi</span>' ?></dd>
      </div>
    </dl>
    </div>
  </div>

  <div class="account-panel" role="tabpanel" id="panel-sandi" aria-labelledby="tab-sandi"<?= $tabSandi ? '' : ' hidden' ?>>
    <div class="account-panel-head">
      <h2 class="account-panel-title">Ubah kata sandi</h2>
      <p class="account-panel-note">Masukkan kata sandi lama untuk menyimpan kata sandi baru.</p>
    </div>
    <?php tampilkanGalat($galat) ?>

  <form method="post" class="auth-form account-password-form">
    <?= inputCsrf() ?>
    <div class="auth-bidang">
      <label for="lama">Kata sandi lama</label>
      <div class="auth-sandi">
        <input type="password" id="lama" name="lama" autocomplete="current-password" required>
        <button type="button" class="auth-sandi-tombol" aria-controls="lama"
                aria-pressed="false" aria-label="Tampilkan kata sandi" hidden>Lihat</button>
      </div>
    </div>
    <div class="account-password-grid">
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
    </div>
    <button class="auth-tombol account-submit">Ubah kata sandi</button>
  </form>
  </div>
  </section>
</div>
<script>
(function () {
  var tabs = Array.prototype.slice.call(document.querySelectorAll('.account-tab[role="tab"]'));
  if (!tabs.length) return;
  function activate(tab, moveFocus, updateHash) {
    tabs.forEach(function (t) {
      var active = t === tab;
      t.setAttribute('aria-selected', String(active));
      t.tabIndex = active ? 0 : -1;
      var panel = document.getElementById(t.getAttribute('aria-controls'));
      if (panel) panel.hidden = !active;
    });
    if (updateHash) {
      history.replaceState(null, '', tab.id === 'tab-sandi' ? '#ganti-sandi' : '#profil');
    }
    if (moveFocus) tab.focus();
  }
  if (location.hash === '#ganti-sandi') {
    var sandiTab = document.getElementById('tab-sandi');
    if (sandiTab) activate(sandiTab, false, false);
  }
  tabs.forEach(function (t, idx) {
    t.addEventListener('click', function () { activate(t, false, true); });
    t.addEventListener('keydown', function (e) {
      if (e.key === 'ArrowRight' || e.key === 'ArrowDown' || e.key === 'ArrowLeft' || e.key === 'ArrowUp') {
        e.preventDefault();
        var step = (e.key === 'ArrowRight' || e.key === 'ArrowDown') ? 1 : tabs.length - 1;
        activate(tabs[(idx + step) % tabs.length], true, true);
      }
    });
  });
})();
</script>
<?php kaki() ?>
