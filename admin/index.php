<?php
require __DIR__ . '/_awal.php';

const BATAS_TAMPIL = 200;

$cari = dariGet('q');
$daftar = kueri(
    SQL_PELATIHAN . "WHERE CONCAT_WS(' ', p.nama, p.lokasi) LIKE ? ORDER BY p.mulai DESC, p.id DESC LIMIT " . BATAS_TAMPIL,
    [polaLike($cari)]
)->fetchAll();

kepala('Kelola jadwal');
?>
<div class="admin-atas admin-schedule-header">
  <h1>Kelola jadwal</h1>
  <a class="admin-schedule-add" href="form.php">
    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
      <path d="M8 3v10M3 8h10"/>
    </svg>
    Tambah pelatihan
  </a>
</div>

<form class="admin-schedule-search">
  <label class="sr-only" for="q">Cari</label>
  <input type="search" id="q" name="q" value="<?= e($cari) ?>" placeholder="Cari nama atau lokasi" class="admin-schedule-input">
  <button class="admin-schedule-search-btn">Cari</button>
  <?php if ($cari !== ''): ?>
  <a class="admin-schedule-reset" href="index.php">Reset</a>
  <?php endif ?>
</form>

<div class="admin-schedule-table-wrap table-responsive">
  <table class="admin-schedule-table">
    <thead>
      <tr>
        <th>Pelatihan</th>
        <th>Tanggal</th>
        <th>Lokasi</th>
        <th class="admin-schedule-num">Peserta</th>
        <th class="admin-schedule-col-aksi">Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($daftar as $pelatihan): ?>
      <tr>
        <td>
          <span class="tanda" style="background:<?= e($pelatihan['warna']) ?>"></span><?= e($pelatihan['nama']) ?>
        </td>
        <td class="admin-schedule-tgl"><?= formatRentang($pelatihan['mulai'], $pelatihan['selesai']) ?></td>
        <td class="admin-schedule-loc"><?= e($pelatihan['lokasi'] ?: '–') ?></td>
        <td class="admin-schedule-num"><?= e($pelatihan['peserta'] ?? '–') ?></td>
        <td class="admin-schedule-aksi">
          <a class="admin-schedule-edit" href="form.php?id=<?= $pelatihan['id'] ?>" aria-label="Ubah <?= e($pelatihan['nama']) ?>">Ubah</a>
        </td>
      </tr>
      <?php endforeach ?>
      <?php if (!$daftar): ?>
      <tr><td colspan="5">Tidak ada pelatihan yang cocok.</td></tr>
      <?php endif ?>
    </tbody>
  </table>
</div>

<?php if (count($daftar) === BATAS_TAMPIL): ?>
<p class="kaki">Hanya <?= BATAS_TAMPIL ?> teratas yang tampil. Gunakan pencarian untuk yang lain.</p>
<?php endif ?>
<?php kaki() ?>
