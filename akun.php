<?php
require __DIR__ . '/inc/sesi.php';

$saya = wajibMasuk();
$galat = [];
$galatProfil = [];
$editProfil = false;
$suksesProfil = dariGet('profil') === 'tersimpan';

$bulanId = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

if (adaKiriman() && dariPost('aksi') === 'simpan_profil') {
    $jkInput = trim(dariPost('jenis_kelamin'));
    $hariInput = (int) dariPost('tgl_hari');
    $bulanInput = (int) dariPost('tgl_bulan');
    $tahunInput = (int) dariPost('tgl_tahun');
    $nipInput = trim(dariPost('nip'));

    if ($jkInput !== 'L' && $jkInput !== 'P') {
        $galatProfil[] = 'Pilih jenis kelamin.';
    }

    $tglFormat = '';
    if (
        $hariInput < 1 || $bulanInput < 1 || $tahunInput < 1940 ||
        !checkdate($bulanInput, $hariInput, $tahunInput)
    ) {
        $galatProfil[] = 'Tanggal lahir tidak valid.';
    } else {
        $tglFormat = sprintf('%04d-%02d-%02d', $tahunInput, $bulanInput, $hariInput);
        if ($tglFormat > date('Y-m-d')) {
            $galatProfil[] = 'Tanggal lahir tidak boleh melebihi hari ini.';
        }
    }

    if (!preg_match('/^\d{18}$/', $nipInput)) {
        $galatProfil[] = 'NIP harus berisi 18 digit angka tanpa spasi.';
    }

    if (!$galatProfil) {
        kueri(
            'UPDATE pengguna SET jenis_kelamin = ?, tanggal_lahir = ?, nip = ? WHERE id = ?',
            [$jkInput, $tglFormat, $nipInput, $saya['id']]
        );
        alihkan('akun.php?profil=tersimpan#profil');
    }

    $editProfil = true;
} elseif (adaKiriman()) {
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
$savedHari = 0;
$savedBulan = 0;
$savedTahun = 0;
if ($tanggalLahirMentah !== '') {
    $tglObj = DateTimeImmutable::createFromFormat('Y-m-d', $tanggalLahirMentah);
    if ($tglObj && $tglObj->format('Y-m-d') === $tanggalLahirMentah) {
        $savedHari = (int) $tglObj->format('j');
        $savedBulan = (int) $tglObj->format('n');
        $savedTahun = (int) $tglObj->format('Y');
        $tanggalLahirTeks = $savedHari . ' ' . $bulanId[$savedBulan] . ' ' . $savedTahun;
    }
}

$profilLengkap = $jenisKelaminKode !== '' && $tanggalLahirTeks !== '' && $nip !== '';
$formJk = $editProfil ? trim(dariPost('jenis_kelamin')) : $jenisKelaminKode;
$formHari = $editProfil ? (int) dariPost('tgl_hari') : $savedHari;
$formBulan = $editProfil ? (int) dariPost('tgl_bulan') : $savedBulan;
$formTahun = $editProfil ? (int) dariPost('tgl_tahun') : $savedTahun;
$formNip = $editProfil ? trim(dariPost('nip')) : $nip;

$tabSandi = !empty($galat) || (dariGet('tab') === 'sandi' && !$editProfil && !$suksesProfil);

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
      <div class="account-panel-head account-panel-head--row">
        <div>
          <h2 class="account-panel-title">Informasi profil</h2>
          <p class="account-panel-note">Data akun Anda. Lengkapi jenis kelamin, tanggal lahir, dan NIP Anda.</p>
        </div>
        <button type="button" id="btn-edit-profil"
                class="<?= $profilLengkap ? 'account-btn-outline' : 'account-btn-primary' ?>"<?= $editProfil ? ' hidden' : '' ?>>
          <?= $profilLengkap ? 'Ubah profil' : 'Lengkapi profil' ?>
        </button>
      </div>
      <?php if ($suksesProfil): ?>
        <p class="kabar" role="status">Profil berhasil disimpan.</p>
      <?php endif ?>
      <?php tampilkanGalat($galatProfil) ?>
      <div class="account-profile">
    <div class="account-photo">
      <?php if ($foto !== ''): ?>
        <?php // Validasi path/prefix direktori unggahan dapat ditambahkan di sini saat fitur foto aktif. ?>
        <img src="<?= e($foto) ?>" alt="Foto profil" class="account-photo-img">
      <?php else: ?>
        <span class="account-photo-initials" aria-label="Inisial profil"><?= e($inisial) ?></span>
      <?php endif ?>
    </div>

    <div class="account-profile-body">
    <dl class="account-details" id="profil-view"<?= $editProfil ? ' hidden' : '' ?>>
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

    <form method="post" class="account-edit-form" id="profil-edit"<?= $editProfil ? '' : ' hidden' ?>>
      <?= inputCsrf() ?>
      <input type="hidden" name="aksi" value="simpan_profil">

      <dl class="account-details account-details--compact">
        <div class="account-detail-row">
          <dt>Username</dt>
          <dd><?= e($saya['username']) ?></dd>
        </div>
        <div class="account-detail-row">
          <dt>Nama lengkap</dt>
          <dd><?= $namaLengkap !== '' ? e($namaLengkap) : '<span class="account-empty">Belum diisi</span>' ?></dd>
        </div>
      </dl>

      <div class="account-field">
        <span class="account-label" id="lbl-jk">Jenis kelamin</span>
        <div class="account-gender-toggle" role="radiogroup" aria-labelledby="lbl-jk">
          <label class="account-gender-opt">
            <input type="radio" name="jenis_kelamin" value="L"<?= $formJk === 'L' ? ' checked' : '' ?> required>
            <span>Laki-laki</span>
          </label>
          <label class="account-gender-opt">
            <input type="radio" name="jenis_kelamin" value="P"<?= $formJk === 'P' ? ' checked' : '' ?>>
            <span>Perempuan</span>
          </label>
        </div>
      </div>

      <div class="account-field">
        <label class="account-label" for="tgl_hari">Tanggal lahir</label>
        <div class="account-date-grid">
          <select id="tgl_hari" name="tgl_hari" class="account-select" aria-label="Tanggal lahir" required>
            <option value="">Tanggal</option>
            <?php for ($h = 1; $h <= 31; $h++): ?>
            <option value="<?= $h ?>"<?= $formHari === $h ? ' selected' : '' ?>><?= $h ?></option>
            <?php endfor ?>
          </select>
          <select id="tgl_bulan" name="tgl_bulan" class="account-select" aria-label="Bulan lahir" required>
            <option value="">Bulan</option>
            <?php foreach ($bulanId as $num => $namaBulan): ?>
            <option value="<?= $num ?>"<?= $formBulan === $num ? ' selected' : '' ?>><?= $namaBulan ?></option>
            <?php endforeach ?>
          </select>
          <select id="tgl_tahun" name="tgl_tahun" class="account-select" aria-label="Tahun lahir" required>
            <option value="">Tahun</option>
            <?php for ($t = (int) date('Y'); $t >= 1940; $t--): ?>
            <option value="<?= $t ?>"<?= $formTahun === $t ? ' selected' : '' ?>><?= $t ?></option>
            <?php endfor ?>
          </select>
        </div>
      </div>

      <div class="account-field">
        <label class="account-label" for="nip">NIP</label>
        <input type="text" id="nip" name="nip" class="account-input account-nip"
               inputmode="numeric" autocomplete="off" maxlength="18" pattern="[0-9]{18}"
               placeholder="Contoh: 199505122020121001" value="<?= e($formNip) ?>" required>
        <p class="petunjuk">Masukkan 18 digit angka tanpa spasi.</p>
      </div>

      <div class="account-edit-actions">
        <button type="submit" class="account-btn-primary account-btn-lg">Simpan profil</button>
        <button type="button" id="btn-batal-profil" class="account-btn-outline account-btn-lg">Batal</button>
      </div>
    </form>
    </div>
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

  var btnEdit = document.getElementById('btn-edit-profil');
  var btnCancel = document.getElementById('btn-batal-profil');
  var viewEl = document.getElementById('profil-view');
  var formEl = document.getElementById('profil-edit');
  if (btnEdit && btnCancel && viewEl && formEl) {
    btnEdit.addEventListener('click', function () {
      viewEl.hidden = true;
      btnEdit.hidden = true;
      formEl.hidden = false;
      var first = formEl.querySelector('input, select');
      if (first) first.focus();
    });
    btnCancel.addEventListener('click', function () {
      formEl.reset();
      syncDays();
      formEl.hidden = true;
      viewEl.hidden = false;
      btnEdit.hidden = false;
      btnEdit.focus();
    });
  }

  var selDay = document.getElementById('tgl_hari');
  var selMonth = document.getElementById('tgl_bulan');
  var selYear = document.getElementById('tgl_tahun');
  function syncDays() {
    if (!selDay || !selMonth || !selYear) return;
    var m = parseInt(selMonth.value, 10);
    var y = parseInt(selYear.value, 10);
    var max = m ? new Date(y || 2000, m, 0).getDate() : 31;
    var cur = parseInt(selDay.value, 10);
    Array.prototype.forEach.call(selDay.options, function (opt) {
      var d = parseInt(opt.value, 10);
      if (d) opt.disabled = d > max;
    });
    if (cur && cur > max) selDay.value = '';
  }
  if (selMonth && selYear) {
    selMonth.addEventListener('change', syncDays);
    selYear.addEventListener('change', syncDays);
    syncDays();
  }
})();
</script>
<?php kaki() ?>
