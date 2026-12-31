<?php
require __DIR__ . '/inc/sesi.php';

$saya = wajibMasuk();

if (adaKiriman()) {
    kueri(
        'DELETE FROM simpanan WHERE pengguna_id = ? AND pelatihan_id = ?',
        [$saya['id'], (int) dariPost('id')]
    );
    beriKabar('Pelatihan dihapus dari jadwalmu.');
    alihkan('jadwal-saya.php');
}

$semua = kueri(
    SQL_PELATIHAN . 'JOIN simpanan s ON s.pelatihan_id = p.id WHERE s.pengguna_id = ? ORDER BY p.mulai, p.id',
    [$saya['id']]
)->fetchAll();

$akanDatang = [];
$sudahSelesai = [];
foreach ($semua as $pelatihan) {
    if ($pelatihan['selesai'] < date('Y-m-d')) {
        $sudahSelesai[] = $pelatihan;
    } else {
        $akanDatang[] = $pelatihan;
    }
}

function tampilkanDaftar($judul, $daftar, $selesai = false)
{
    if (!$daftar) {
        return;
    }
    ?>
<section class="saved-section<?= $selesai ? ' is-past' : '' ?>">
  <h2 class="saved-sub"><?= $judul ?> <span>(<?= count($daftar) ?>)</span></h2>
  <div class="saved-table-wrap">
    <table class="saved-table">
      <thead>
        <tr>
          <th scope="col">Pelatihan</th>
          <th scope="col">Tanggal</th>
          <th scope="col">Lokasi</th>
          <th scope="col" class="saved-col-aksi">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($daftar as $pelatihan): ?>
        <tr>
          <td data-label="Pelatihan">
            <a class="saved-link" href="index.php?id=<?= $pelatihan['id'] ?>">
              <span class="saved-dot" style="--w:<?= e($pelatihan['warna']) ?>" aria-hidden="true"></span>
              <span>
                <span class="saved-nama"><?= e($pelatihan['nama']) ?></span>
                <span class="saved-jenis"><?= e($pelatihan['jenis']) ?></span>
              </span>
            </a>
          </td>
          <td data-label="Tanggal" class="saved-tgl"><?= formatRentang($pelatihan['mulai'], $pelatihan['selesai']) ?></td>
          <td data-label="Lokasi" class="saved-lokasi"><?= $pelatihan['lokasi'] ? e($pelatihan['lokasi']) : '—' ?></td>
          <td data-label="Aksi" class="saved-aksi">
            <form method="post">
              <?= inputCsrf() ?>
              <button class="saved-hapus-btn" name="id" value="<?= $pelatihan['id'] ?>"
                      aria-label="Hapus <?= e($pelatihan['nama']) ?> dari jadwal saya">Hapus</button>
            </form>
          </td>
        </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</section>
<?php
}

kepala('Jadwal saya');
?>
<div class="saved-header">
  <div>
    <h1>Jadwal saya</h1>
    <p class="saved-subtitle">Daftar pelatihan yang Anda simpan untuk diikuti.</p>
  </div>
  <a class="tombol utama" href="index.php">Cari pelatihan</a>
</div>

<?php if ($semua): ?>
<div class="saved-summary" aria-label="Ringkasan jadwal tersimpan">
  <div class="saved-stat">
    <span class="saved-stat-val"><?= count($semua) ?></span>
    <span class="saved-stat-lbl">Total disimpan</span>
  </div>
  <div class="saved-stat">
    <span class="saved-stat-val"><?= count($akanDatang) ?></span>
    <span class="saved-stat-lbl">Akan datang</span>
  </div>
  <div class="saved-stat">
    <span class="saved-stat-val"><?= count($sudahSelesai) ?></span>
    <span class="saved-stat-lbl">Sudah selesai</span>
  </div>
</div>
<?php else: ?>
<section class="saved-empty">
  <h2>Belum ada pelatihan yang disimpan</h2>
  <p>Buka jadwal pelatihan, pilih salah satu pelatihan, lalu klik “Simpan ke jadwal saya”.</p>
  <a class="tombol utama" href="index.php">Lihat jadwal pelatihan</a>
</section>
<?php endif ?>

<?php tampilkanDaftar('Berlangsung dan akan datang', $akanDatang) ?>
<?php tampilkanDaftar('Sudah selesai', $sudahSelesai, true) ?>
<?php kaki() ?>
