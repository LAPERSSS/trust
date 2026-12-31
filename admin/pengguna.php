<?php
require __DIR__ . '/_awal.php';

if (adaKiriman()) {
    $id = (int) dariPost('id');
    $peran = dariPost('peran');

    if ($id === (int) $saya['id']) {
        beriKabar('Peran dan akunmu sendiri hanya bisa diubah oleh admin lain.');
    } elseif (isset($_POST['hapus'])) {
        kueri('DELETE FROM pengguna WHERE id = ?', [$id]);
        beriKabar('Akun dihapus.');
    } elseif ($peran === 'admin' || $peran === 'user') {
        kueri('UPDATE pengguna SET peran = ? WHERE id = ?', [$peran, $id]);
        beriKabar('Peran disimpan.');
    }

    alihkan('pengguna.php');
}

$daftar = kueri('SELECT id, nama, username, peran, dibuat FROM pengguna ORDER BY peran, nama, id')->fetchAll();

kepala('Pengguna');
?>
<div class="admin-atas"><h1>Pengguna</h1></div>

<div class="admin-users-table-wrap table-responsive">
  <table class="admin-users-table">
    <thead>
      <tr>
        <th>Nama</th>
        <th>Username</th>
        <th>Terdaftar</th>
        <th>Peran</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($daftar as $pengguna): ?>
      <tr>
        <td><?= e($pengguna['nama']) ?></td>
        <td><?= e($pengguna['username']) ?></td>
        <td class="tgl"><?= formatTanggal($pengguna['dibuat']) ?></td>
        <td>
          <?php if ($pengguna['id'] === $saya['id']): ?>
          <span class="admin-users-self-badge"><?= e(ucfirst($pengguna['peran'])) ?> (kamu)</span>
          <?php else: ?>
          <form method="post" class="admin-users-actions">
            <?= inputCsrf() ?>
            <input type="hidden" name="id" value="<?= $pengguna['id'] ?>">
            <div class="admin-users-role" role="group" aria-label="Peran <?= e($pengguna['nama']) ?>">
              <label class="admin-users-role-opt">
                <input type="radio" name="peran" value="user"<?= $pengguna['peran'] === 'user' ? ' checked' : '' ?>>
                <span class="admin-users-role-lbl is-user">User</span>
              </label>
              <label class="admin-users-role-opt">
                <input type="radio" name="peran" value="admin"<?= $pengguna['peran'] === 'admin' ? ' checked' : '' ?>>
                <span class="admin-users-role-lbl is-admin">Admin</span>
              </label>
            </div>
            <button class="admin-users-save">Simpan</button>
            <button class="admin-users-delete" name="hapus" value="1"
                    onclick="return confirm('Hapus akun ini beserta jadwal simpanannya?')">Hapus</button>
          </form>
          <?php endif ?>
        </td>
      </tr>
      <?php endforeach ?>
    </tbody>
  </table>
</div>
<?php kaki() ?>
