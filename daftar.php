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
$jenisKelaminInput = trim(dariPost('jenis_kelamin'));
$tglHari = trim(dariPost('tgl_hari'));
$tglBulan = trim(dariPost('tgl_bulan'));
$tglTahun = trim(dariPost('tgl_tahun'));
$nip = trim(dariPost('nip'));

$bulanId = [
    1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
    'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
];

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

    $jenisKelamin = null;
    if ($jenisKelaminInput !== '') {
        if ($jenisKelaminInput === 'L' || $jenisKelaminInput === 'P') {
            $jenisKelamin = $jenisKelaminInput;
        } else {
            $galat[] = 'Jenis kelamin tidak valid.';
        }
    }

    $tanggalLahir = null;
    if ($tglHari !== '' || $tglBulan !== '' || $tglTahun !== '') {
        if ($tglHari === '' || $tglBulan === '' || $tglTahun === '') {
            $galat[] = 'Lengkapi tanggal, bulan, dan tahun lahir, atau kosongkan ketiganya.';
        } else {
            $h = (int) $tglHari;
            $b = (int) $tglBulan;
            $t = (int) $tglTahun;
            if ($h < 1 || $b < 1 || $t < 1940 || !checkdate($b, $h, $t)) {
                $galat[] = 'Tanggal lahir tidak valid.';
            } else {
                $tglFormat = sprintf('%04d-%02d-%02d', $t, $b, $h);
                if ($tglFormat > date('Y-m-d')) {
                    $galat[] = 'Tanggal lahir tidak boleh melebihi hari ini.';
                } else {
                    $tanggalLahir = $tglFormat;
                }
            }
        }
    }

    $nipSimpan = null;
    if ($nip !== '') {
        if (!preg_match('/^\d{18}$/', $nip)) {
            $galat[] = 'NIP harus berisi tepat 18 digit angka tanpa spasi.';
        } else {
            $nipSimpan = $nip;
        }
    }

    if (!$galat) {
        $hash = password_hash(dariPost('sandi'), PASSWORD_BCRYPT);
        $peran = $adminPertama ? 'admin' : 'user';

        kueri(
            'INSERT INTO pengguna (nama, username, sandi, peran, jenis_kelamin, tanggal_lahir, nip) VALUES (?, ?, ?, ?, ?, ?, ?)',
            [$nama, $username, $hash, $peran, $jenisKelamin, $tanggalLahir, $nipSimpan]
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
<section class="auth-kartu auth-card--wide" aria-labelledby="auth-judul">
  <h1 class="auth-judul" id="auth-judul"><?= $judul ?></h1>
  <p class="auth-sub">Buat akun untuk mengakses jadwal pelatihan.</p>
  <?php tampilkanGalat($galat) ?>

  <form method="post" class="auth-form">
    <?= inputCsrf() ?>
    <div class="auth-grid-2">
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
    </div>

    <hr class="auth-divider auth-divider--tight">

    <div class="auth-section-head">
      <h2 class="auth-section-title auth-section-title--sm">Data profil (opsional)</h2>
      <p class="auth-section-sub">Boleh dikosongkan dan dilengkapi nanti di halaman Akun.</p>
    </div>

    <div class="auth-grid-profile">
      <div class="auth-bidang">
        <div class="auth-label-row">
          <span class="account-label" id="lbl-jk">Jenis kelamin</span>
          <button type="button" id="btn-reset-jk" class="auth-clear-btn"<?= $jenisKelaminInput !== '' ? '' : ' hidden' ?>>Hapus pilihan</button>
        </div>
        <div class="account-gender-toggle" role="radiogroup" aria-labelledby="lbl-jk">
          <label class="account-gender-opt">
            <input type="radio" name="jenis_kelamin" value="L"<?= $jenisKelaminInput === 'L' ? ' checked' : '' ?>>
            <span>Laki-laki</span>
          </label>
          <label class="account-gender-opt">
            <input type="radio" name="jenis_kelamin" value="P"<?= $jenisKelaminInput === 'P' ? ' checked' : '' ?>>
            <span>Perempuan</span>
          </label>
        </div>
      </div>

      <div class="auth-bidang">
        <label for="nip">NIP</label>
        <input type="text" id="nip" name="nip" class="account-nip"
               inputmode="numeric" autocomplete="off" maxlength="18" pattern="[0-9]{18}"
               placeholder="18 digit angka" value="<?= e($nip) ?>">
        <p class="petunjuk">18 digit angka tanpa spasi.</p>
      </div>
    </div>

    <div class="auth-bidang">
      <label for="tgl_hari">Tanggal lahir</label>
      <div class="account-date-grid">
        <select id="tgl_hari" name="tgl_hari" class="account-select" aria-label="Tanggal lahir">
          <option value="">Tanggal</option>
          <?php for ($h = 1; $h <= 31; $h++): ?>
          <option value="<?= $h ?>"<?= (int) $tglHari === $h ? ' selected' : '' ?>><?= $h ?></option>
          <?php endfor ?>
        </select>
        <select id="tgl_bulan" name="tgl_bulan" class="account-select" aria-label="Bulan lahir">
          <option value="">Bulan</option>
          <?php foreach ($bulanId as $num => $namaBulan): ?>
          <option value="<?= $num ?>"<?= (int) $tglBulan === $num ? ' selected' : '' ?>><?= $namaBulan ?></option>
          <?php endforeach ?>
        </select>
        <select id="tgl_tahun" name="tgl_tahun" class="account-select" aria-label="Tahun lahir">
          <option value="">Tahun</option>
          <?php for ($t = (int) date('Y'); $t >= 1940; $t--): ?>
          <option value="<?= $t ?>"<?= (int) $tglTahun === $t ? ' selected' : '' ?>><?= $t ?></option>
          <?php endfor ?>
        </select>
      </div>
    </div>

    <button class="auth-tombol"><?= $adminPertama ? 'Buat admin' : 'Daftar' ?></button>
  </form>
  <?php if (!$adminPertama): ?>
  <p class="auth-alih">Sudah punya akun? <a href="masuk.php">Masuk</a></p>
  <?php endif ?>
</section>
<script>
(function () {
  var radios = Array.prototype.slice.call(document.querySelectorAll('input[name="jenis_kelamin"]'));
  var resetJk = document.getElementById('btn-reset-jk');
  if (radios.length && resetJk) {
    function syncJk() {
      resetJk.hidden = !radios.some(function (r) { return r.checked; });
    }
    radios.forEach(function (r) { r.addEventListener('change', syncJk); });
    resetJk.addEventListener('click', function () {
      radios.forEach(function (r) { r.checked = false; });
      syncJk();
    });
    syncJk();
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
