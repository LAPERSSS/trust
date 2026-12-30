<?php
require __DIR__ . '/inc/sesi.php';

const BATAS_GAGAL_PER_AKUN = 5;
const BATAS_GAGAL_PER_IP = 30;

$lanjut = tujuanAman(dariGet('lanjut'));

$pengguna = penggunaAktif();
if ($pengguna) {
    alihkan(halamanAwal($pengguna, $lanjut));
}
if (!adaAdmin()) {
    alihkan('daftar.php');
}

$galat = [];
$username = mb_substr(trim(dariPost('username')), 0, 50);

if (adaKiriman()) {
    $ip = $_SERVER['REMOTE_ADDR'];

    if (terlaluSeringGagal($username, $ip)) {
        http_response_code(429);
        $galat[] = 'Terlalu banyak percobaan. Coba lagi 15 menit lagi.';
    } else {
        $pengguna = kueri('SELECT * FROM pengguna WHERE username = ?', [$username])->fetch();

        // Tetap verifikasi hash palsu supaya lama responsnya tidak membocorkan username yang terdaftar
        $hashPalsu = '$2y$10$usesomesillystringfore7hnbRJHxXVLeakoG8K30oukPsA.ztMG';
        $sandiCocok = password_verify(dariPost('sandi'), $pengguna ? $pengguna['sandi'] : $hashPalsu);

        if ($pengguna && $sandiCocok) {
            kueri('DELETE FROM percobaan_login WHERE username = ? AND ip = ?', [$username, $ip]);
            mulaiSesi($pengguna['id'], $pengguna['sandi']);
            alihkan(halamanAwal($pengguna, $lanjut));
        }

        kueri('INSERT INTO percobaan_login (username, ip, waktu) VALUES (?, ?, NOW())', [$username, $ip]);
        $galat[] = 'Username atau kata sandi salah.';
    }
}

function halamanAwal($pengguna, $lanjut)
{
    if ($lanjut) {
        return $lanjut;
    }
    return $pengguna['peran'] === 'admin' ? 'admin/index.php' : 'index.php';
}

function terlaluSeringGagal($username, $ip)
{
    kueri('DELETE FROM percobaan_login WHERE waktu < NOW() - INTERVAL 15 MINUTE');

    $gagalAkun = kueri(
        'SELECT COUNT(*) FROM percobaan_login WHERE username = ? AND ip = ?',
        [$username, $ip]
    )->fetchColumn();
    $gagalIp = kueri('SELECT COUNT(*) FROM percobaan_login WHERE ip = ?', [$ip])->fetchColumn();

    return $gagalAkun >= BATAS_GAGAL_PER_AKUN || $gagalIp >= BATAS_GAGAL_PER_IP;
}

kepala('Masuk');
?>
<div class="admin-atas"><h1>Masuk</h1></div>
<?php tampilkanGalat($galat) ?>

<form method="post" class="isian sempit">
  <?= inputCsrf() ?>
  <div>
    <label for="username">Username</label>
    <input id="username" name="username" value="<?= e($username) ?>" maxlength="50"
           autocomplete="username" autocapitalize="none" required autofocus>
  </div>
  <div>
    <label for="sandi">Kata sandi</label>
    <input type="password" id="sandi" name="sandi" autocomplete="current-password" required>
  </div>
  <div class="aksi"><button class="tombol utama">Masuk</button></div>
  <p>Belum punya akun? <a href="daftar.php?lanjut=<?= e(urlencode($lanjut)) ?>">Daftar</a></p>
</form>
<?php kaki() ?>
