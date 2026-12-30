<?php
require __DIR__ . '/_awal.php';

$id = (int) dariGet('id');
$jenis = kueri('SELECT id, nama FROM jenis ORDER BY id')->fetchAll(PDO::FETCH_KEY_PAIR);
$galat = [];

$pelatihan = [
    'nama' => '',
    'jenis_id' => '',
    'penyelenggara' => 'bpsdmd',
    'mulai' => '',
    'selesai' => '',
    'peserta' => '',
    'lokasi' => '',
    'keterangan' => '',
];

if ($id) {
    $pelatihan = kueri('SELECT * FROM pelatihan WHERE id = ?', [$id])->fetch();
    if (!$pelatihan) {
        beriKabar('Pelatihan itu sudah tidak ada.');
        alihkan('index.php');
    }
}

if ($id && isset($_POST['hapus'])) {
    kueri('DELETE FROM pelatihan WHERE id = ?', [$id]);
    beriKabar('Pelatihan dihapus.');
    alihkan('index.php');
}

if (adaKiriman()) {
    $pelatihan = [
        'nama' => trim(dariPost('nama')),
        'jenis_id' => dariPost('jenis_id'),
        'penyelenggara' => dariPost('penyelenggara'),
        'mulai' => dariPost('mulai'),
        'selesai' => dariPost('selesai'),
        'peserta' => trim(dariPost('peserta')),
        'lokasi' => trim(dariPost('lokasi')),
        'keterangan' => trim(dariPost('keterangan')),
    ];
    $galat = periksaPelatihan($pelatihan, $jenis);

    if (!$galat) {
        simpanPelatihan($id, $pelatihan);
        beriKabar('Pelatihan disimpan.');
        alihkan('index.php');
    }
}

function periksaPelatihan($pelatihan, $jenis)
{
    $galat = [];

    if ($pelatihan['nama'] === '' || mb_strlen($pelatihan['nama']) > 255) {
        $galat[] = 'Isi nama pelatihan, maksimal 255 karakter.';
    }
    if (!isset($jenis[$pelatihan['jenis_id']])) {
        $galat[] = 'Pilih jenis pelatihan.';
    }
    if (!isset(PENYELENGGARA[$pelatihan['penyelenggara']])) {
        $galat[] = 'Pilih penyelenggara.';
    }
    if (!tanggalValid($pelatihan['mulai']) || !tanggalValid($pelatihan['selesai'])) {
        $galat[] = 'Isi tanggal mulai dan selesai.';
    } elseif ($pelatihan['selesai'] < $pelatihan['mulai']) {
        $galat[] = 'Tanggal selesai tidak boleh sebelum tanggal mulai.';
    }
    if ($pelatihan['peserta'] !== '' && !jumlahPesertaValid($pelatihan['peserta'])) {
        $galat[] = 'Jumlah peserta harus angka 1–65535, atau kosongkan.';
    }
    if (mb_strlen($pelatihan['lokasi']) > 100) {
        $galat[] = 'Lokasi maksimal 100 karakter.';
    }

    return $galat;
}

function jumlahPesertaValid($jumlah)
{
    return ctype_digit($jumlah) && $jumlah >= 1 && $jumlah <= 65535;
}

function simpanPelatihan($id, $pelatihan)
{
    $parameter = [
        $pelatihan['nama'],
        $pelatihan['jenis_id'],
        $pelatihan['penyelenggara'],
        $pelatihan['mulai'],
        $pelatihan['selesai'],
        $pelatihan['peserta'] ?: null,
        $pelatihan['lokasi'],
        $pelatihan['keterangan'] ?: null,
    ];

    if ($id) {
        kueri(
            'UPDATE pelatihan
             SET nama = ?, jenis_id = ?, penyelenggara = ?, mulai = ?, selesai = ?,
                 peserta = ?, lokasi = ?, keterangan = ?
             WHERE id = ?',
            [...$parameter, $id]
        );
    } else {
        kueri(
            'INSERT INTO pelatihan
                (nama, jenis_id, penyelenggara, mulai, selesai, peserta, lokasi, keterangan)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)',
            $parameter
        );
    }
}

function pilihan($daftar, $terpilih)
{
    foreach ($daftar as $nilai => $label) {
        $selected = (string) $nilai === (string) $terpilih ? ' selected' : '';
        echo '<option value="' . e($nilai) . '"' . $selected . '>' . e($label) . '</option>';
    }
}

$daftarLokasi = kueri("SELECT DISTINCT lokasi FROM pelatihan WHERE lokasi <> '' ORDER BY lokasi")
    ->fetchAll(PDO::FETCH_COLUMN);

$judul = $id ? 'Ubah pelatihan' : 'Tambah pelatihan';
kepala($judul);
?>
<div class="admin-atas"><h1><?= $judul ?></h1></div>
<?php tampilkanGalat($galat) ?>

<form method="post" class="isian">
  <?= inputCsrf() ?>
  <div>
    <label for="nama">Nama pelatihan</label>
    <input id="nama" name="nama" maxlength="255" value="<?= e($pelatihan['nama']) ?>" required>
  </div>
  <div class="separuh">
    <label for="jenis_id">Jenis</label>
    <select id="jenis_id" name="jenis_id" required>
      <option value="">Pilih jenis</option>
      <?php pilihan($jenis, $pelatihan['jenis_id']) ?>
    </select>
  </div>
  <div class="separuh">
    <label for="penyelenggara">Penyelenggara</label>
    <select id="penyelenggara" name="penyelenggara">
      <?php pilihan(PENYELENGGARA, $pelatihan['penyelenggara']) ?>
    </select>
  </div>
  <div class="separuh">
    <label for="mulai">Tanggal mulai</label>
    <input type="date" id="mulai" name="mulai" value="<?= e($pelatihan['mulai']) ?>" required>
  </div>
  <div class="separuh">
    <label for="selesai">Tanggal selesai</label>
    <input type="date" id="selesai" name="selesai" value="<?= e($pelatihan['selesai']) ?>" required>
  </div>
  <div class="separuh">
    <label for="lokasi">Lokasi</label>
    <input id="lokasi" name="lokasi" maxlength="100" list="daftar-lokasi" value="<?= e($pelatihan['lokasi']) ?>">
    <datalist id="daftar-lokasi">
      <?php foreach ($daftarLokasi as $lokasi): ?>
      <option value="<?= e($lokasi) ?>">
      <?php endforeach ?>
    </datalist>
  </div>
  <div class="separuh">
    <label for="peserta">Jumlah peserta (opsional)</label>
    <input type="number" id="peserta" name="peserta" min="1" max="65535" value="<?= e($pelatihan['peserta']) ?>">
  </div>
  <div>
    <label for="keterangan">Keterangan (opsional)</label>
    <textarea id="keterangan" name="keterangan" rows="4"><?= e($pelatihan['keterangan']) ?></textarea>
  </div>
  <div class="aksi">
    <button class="tombol utama">Simpan</button>
    <a class="tombol" href="index.php">Batal</a>
  </div>
</form>

<?php if ($id): ?>
<form method="post" class="hapus" onsubmit="return confirm('Hapus pelatihan ini? Tindakan ini tidak bisa dibatalkan.')">
  <?= inputCsrf() ?>
  <button class="tombol bahaya" name="hapus" value="1">Hapus pelatihan</button>
</form>
<?php endif ?>

<script>
  const mulai = document.getElementById('mulai');
  const selesai = document.getElementById('selesai');

  function batasiTanggalSelesai() {
    selesai.min = mulai.value;
  }

  mulai.addEventListener('change', batasiTanggalSelesai);
  batasiTanggalSelesai();
</script>
<?php kaki() ?>
