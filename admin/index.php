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
<div class="admin-atas">
  <h1>Kelola jadwal</h1>
  <a class="tombol utama" href="form.php">Tambah pelatihan</a>
</div>

<form class="admin-cari cari">
  <label class="sr-only" for="q">Cari</label>
  <input type="search" id="q" name="q" value="<?= e($cari) ?>" placeholder="Cari nama atau lokasi">
  <button class="tombol">Cari</button>
</form>

<div class="tabel">
  <table>
    <thead>
      <tr>
        <th>Pelatihan</th>
        <th>Tanggal</th>
        <th>Lokasi</th>
        <th>Peserta</th>
        <th><span class="sr-only">Aksi</span></th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($daftar as $pelatihan): ?>
      <tr>
        <td>
          <span class="tanda" style="background:<?= e($pelatihan['warna']) ?>"></span><?= e($pelatihan['nama']) ?>
        </td>
        <td class="tgl"><?= formatRentang($pelatihan['mulai'], $pelatihan['selesai']) ?></td>
        <td><?= e($pelatihan['lokasi'] ?: '–') ?></td>
        <td><?= e($pelatihan['peserta'] ?? '–') ?></td>
        <td><a href="form.php?id=<?= $pelatihan['id'] ?>" aria-label="Ubah <?= e($pelatihan['nama']) ?>">Ubah</a></td>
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
