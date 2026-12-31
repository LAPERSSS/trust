<?php
require __DIR__ . '/inc/sesi.php';

$saya = penggunaAktif();
$hariIni = date('Y-m-d');

$idTersimpan = [];
if ($saya) {
    $idTersimpan = kueri('SELECT pelatihan_id FROM simpanan WHERE pengguna_id = ?', [$saya['id']])
        ->fetchAll(PDO::FETCH_COLUMN);
}

$berlangsung = kueri(
    'SELECT penyelenggara, COUNT(*) FROM pelatihan WHERE mulai <= ? AND selesai >= ? GROUP BY penyelenggara',
    [$hariIni, $hariIni]
)->fetchAll(PDO::FETCH_KEY_PAIR);
$diBpsdmd = $berlangsung['bpsdmd'] ?? 0;
$diKabkota = $berlangsung['kabkota'] ?? 0;
$totalBerlangsung = $diBpsdmd + $diKabkota;

$segeraMulai = kueri(SQL_PELATIHAN . 'WHERE p.mulai > ? ORDER BY p.mulai, p.id LIMIT 3', [$hariIni])->fetchAll();
$daftarJenis = kueri('SELECT id, nama, warna FROM jenis ORDER BY id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>TRUST | Training Schedule System - Badan Pengembangan Sumber Daya Manusia Daerah Provinsi Jawa Tengah</title>
  <link rel="icon" type="image/png" href="assets/img/logo-provinsi-jawa-tengah.png">
  <link rel="stylesheet" href="assets/vendor/bootstrap.min.css">
  <link rel="stylesheet" href="assets/vendor/fullcalendar.min.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body
  data-hari-ini="<?= $hariIni ?>"
  data-sudah-masuk="<?= $saya ? 1 : 0 ?>"
  data-csrf="<?= $_SESSION['csrf'] ?>"
  data-tersimpan="<?= e(json_encode($idTersimpan)) ?>"
>
<a class="lompat" href="#jadwal">Langsung ke jadwal</a>

<header class="kepala">
  <div class="wadah">
    <div class="kepala-atas">
      <div class="kepala-merek">
        <a class="merek" href="index.php">
          <img class="hero-brand-logo" src="assets/img/logo-provinsi-jawa-tengah.png" alt="Logo Provinsi Jawa Tengah">
          <span class="hero-brand-divider" aria-hidden="true"></span>
          <span class="hero-brand-text">
            <span class="hero-brand-label-row">
              <span class="hero-brand-label">Jadwal Pelatihan</span>
              <?php if ($saya && $saya['peran'] === 'admin'): ?>
                <span class="nav-admin-badge">Mode admin</span>
              <?php endif ?>
            </span>
            <span class="hero-brand-name"><?= e(NAMA_INSTANSI) ?></span>
          </span>
        </a>
      </div>
      <nav class="menu" aria-label="Akun"><?php menu() ?></nav>
    </div>
    <div class="kini">
      <div>
        <p class="kini-tanggal"><?= namaHari($hariIni) ?>, <?= formatTanggal($hariIni) ?></p>
        <?php if ($totalBerlangsung): ?>
        <h1><?= $totalBerlangsung ?> pelatihan berlangsung hari ini</h1>
        <p class="kini-rinci">
          <?= $diBpsdmd ?> di BPSDMD, <?= $diKabkota ?> di kabupaten/kota.
          <button type="button" class="tautan" data-hari="<?= $hariIni ?>">Lihat semuanya</button>
        </p>
        <?php else: ?>
        <h1>Tidak ada pelatihan hari ini</h1>
        <p class="kini-rinci">
          <?php if ($segeraMulai): ?>
          Pelatihan terdekat dimulai <?= berapaHariLagi($segeraMulai[0]['mulai']) ?>.
          <?php else: ?>
          Belum ada jadwal berikutnya.
          <?php endif ?>
        </p>
        <?php endif ?>
      </div>

      <?php if ($segeraMulai): ?>
      <div class="berikut">
        <h2>Segera dimulai</h2>
        <ul>
          <?php foreach ($segeraMulai as $pelatihan): ?>
          <li>
            <button type="button" data-id="<?= $pelatihan['id'] ?>">
              <span class="berikut-kapan">
                <?= formatTanggal($pelatihan['mulai'], false) ?>
                <small><?= berapaHariLagi($pelatihan['mulai']) ?></small>
              </span>
              <span><?= e($pelatihan['nama']) ?></span>
            </button>
          </li>
          <?php endforeach ?>
        </ul>
      </div>
      <?php endif ?>
    </div>
  </div>

  <svg class="gunung" viewBox="0 0 1440 150" preserveAspectRatio="none" aria-hidden="true">
    <path class="jauh" d="M0 120 C120 112 190 88 262 42 Q280 30 298 43 C360 92 430 108 520 96 C600 84 650 56 706 22 Q722 12 738 23 C800 66 870 108 980 104 C1070 98 1120 74 1180 46 Q1196 38 1212 47 C1280 86 1360 108 1440 110 V150 H0Z"/>
    <path class="dekat" d="M0 138 C200 134 330 118 440 84 Q458 78 476 85 C580 122 700 136 860 128 C930 124 960 106 1010 82 Q1026 74 1042 83 C1120 120 1260 136 1440 132 V150 H0Z"/>
  </svg>
</header>

<main class="wadah" id="jadwal">
  <div class="bulan-pilih">
    <div class="tahun">
      <button type="button" id="tahun-mundur" aria-label="Tahun sebelumnya">‹</button>
      <strong id="tahun"></strong>
      <button type="button" id="tahun-maju" aria-label="Tahun berikutnya">›</button>
    </div>
    <div class="dua-belas" id="bulan" role="group" aria-label="Pilih bulan"></div>
  </div>

  <div class="saring">
    <div class="cari">
      <label class="sr-only" for="q">Cari pelatihan</label>
      <input type="search" id="q" placeholder="Cari nama pelatihan atau lokasi" autocomplete="off">
    </div>
    <div class="jenis" role="group" aria-label="Saring jenis pelatihan">
      <?php foreach ($daftarJenis as $jenis): ?>
      <button type="button" aria-pressed="false" data-jenis="<?= $jenis['id'] ?>" style="--w:<?= e($jenis['warna']) ?>">
        <i></i><?= e($jenis['nama']) ?>
      </button>
      <?php endforeach ?>
    </div>
    <label class="sr-only" for="penyelenggara">Penyelenggara</label>
    <select id="penyelenggara">
      <option value="">Semua penyelenggara</option>
      <?php foreach (PENYELENGGARA as $kode => $nama): ?>
      <option value="<?= $kode ?>"><?= $nama ?></option>
      <?php endforeach ?>
    </select>
  </div>

  <div class="judul-hasil">
    <h2 id="judul" aria-live="polite"></h2>
    <div class="tampilan" id="tampilan" role="group" aria-label="Cara menampilkan">
      <button type="button" data-tampilan="linimasa">Linimasa</button>
      <button type="button" data-tampilan="kalender">Kalender</button>
    </div>
  </div>

  <div id="pesan" hidden></div>
  <div id="linimasa"></div>
  <div id="kalender" hidden></div>
</main>

<footer class="wadah kaki">
  Prototipe doang</a>.
</footer>

<div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-judul" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="modal-judul"></h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body" id="modal-isi"></div>
      <div class="modal-footer" id="modal-kaki"></div>
    </div>
  </div>
</div>

<script src="assets/vendor/jquery.min.js"></script>
<script src="assets/vendor/bootstrap.bundle.min.js"></script>
<script src="assets/vendor/moment.min.js"></script>
<script src="assets/vendor/fullcalendar.min.js"></script>
<script src="assets/vendor/fullcalendar.id.js"></script>
<script src="assets/js/script.js"></script>
<?php modalKeluar() ?>
</body>
</html>
