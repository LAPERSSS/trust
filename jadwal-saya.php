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

function tampilkanDaftar($judul, $daftar)
{
    if (!$daftar) {
        return;
    }
    ?>
<h2 class="sub"><?= $judul ?> (<?= count($daftar) ?>)</h2>
<div class="daftar">
  <?php foreach ($daftar as $pelatihan): ?>
  <div class="baris-simpan">
    <a class="butir" href="index.php?id=<?= $pelatihan['id'] ?>" style="--w:<?= e($pelatihan['warna']) ?>">
      <span class="butir-nama"><?= e($pelatihan['nama']) ?></span>
      <span class="butir-rinci">
        <?= formatRentang($pelatihan['mulai'], $pelatihan['selesai']) ?>
        <?= $pelatihan['lokasi'] ? '· ' . e($pelatihan['lokasi']) : '' ?>
      </span>
    </a>
    <form method="post">
      <?= inputCsrf() ?>
      <button class="tombol" name="id" value="<?= $pelatihan['id'] ?>"
              aria-label="Hapus <?= e($pelatihan['nama']) ?> dari jadwal saya">Hapus</button>
    </form>
  </div>
  <?php endforeach ?>
</div>
<?php
}

kepala('Jadwal saya');
?>
<div class="admin-atas">
  <h1>Jadwal saya</h1>
  <a class="tombol" href="index.php">Cari pelatihan</a>
</div>
<?php if (!$semua): ?>
<p>
  Belum ada pelatihan yang disimpan. Buka <a href="index.php">jadwal</a>,
  klik salah satu pelatihan, lalu pilih “Simpan ke jadwal saya”.
</p>
<?php endif ?>
<?php tampilkanDaftar('Berlangsung dan akan datang', $akanDatang) ?>
<?php tampilkanDaftar('Sudah selesai', $sudahSelesai) ?>
<?php kaki() ?>
