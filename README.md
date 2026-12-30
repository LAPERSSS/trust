# TRUST: Training Schedule System (rancang ulang)

Prototipe belajar, bukan situs resmi BPSDMD. PHP native, MySQL, jQuery, Bootstrap 4, Moment.js, dan FullCalendar 3.
Semua pustaka sudah ada di `assets/vendor`, jadi bisa jalan tanpa internet.

## Menjalankan di XAMPP

1. Pastikan XAMPP memakai PHP 8.1 ke atas.
2. Salin folder `trust` ke `C:\xampp\htdocs\`.
3. Nyalakan Apache dan MySQL.
4. Buka http://localhost/phpmyadmin, tab **Import**, pilih `database/trust.sql`, lalu jalankan. Database `trust` dibuat otomatis. Mengimpor ulang akan menghapus isi tabel lama.
5. Buka http://localhost/trust/
6. Buka http://localhost/trust/masuk.php. Selama belum ada admin, halaman ini mengarahkan ke pembuatan admin pertama (hanya dari komputer server).

**Sudah memasang versi sebelumnya?** Ganti isi folder, lalu impor `database/migrasi-login.sql` sekali saja. Jadwal dan akun admin lama tetap ada. Jangan impor ulang `trust.sql`.

## Peran

| Peran | Cara mendapat akun | Bisa apa |
|---|---|---|
| Admin | Akun pertama, atau diangkat admin lain di menu Pengguna | Tambah, ubah, hapus jadwal, dan mengatur pengguna |
| User | Mendaftar sendiri di `daftar.php` | Menyimpan pelatihan ke Jadwal saya |

Login dikunci 15 menit setelah 5 kali gagal untuk username yang sama dari alamat yang sama.

Kalau MySQL kamu memakai kata sandi, ubah di `inc/config.php`.

## Isi folder

| Lokasi | Isi |
|---|---|
| `index.php` | Halaman jadwal untuk umum |
| `api/pelatihan.php` | Data JSON: `?mulai=2026-12-01&selesai=2026-12-31`, `?q=pppk`, atau `?id=5` |
| `api/ringkasan.php` | Jumlah pelatihan per bulan |
| `api/ics.php` | Berkas untuk Google Calendar, Outlook, atau kalender HP |
| `masuk.php`, `daftar.php`, `keluar.php`, `akun.php` | Login, pendaftaran, keluar, ganti kata sandi |
| `jadwal-saya.php` | Pelatihan yang disimpan user |
| `api/simpanan.php` | Menyimpan atau menghapus pelatihan dari Jadwal saya |
| `admin/` | Kelola jadwal dan pengguna (khusus admin) |
| `inc/config.php` | Pengaturan database (bawaannya cocok untuk XAMPP) |
| `inc/fungsi.php`, `inc/sesi.php`, `inc/tampilan.php` | Fungsi umum, login, dan kerangka halaman |
| `database/trust.sql` | Struktur tabel dan data contoh |
| `assets/js/script.js` | Linimasa, kalender, saringan, dan pencarian |

## Data contoh

- Jadwal Desember 2026 disalin dari tampilan situs lama. Tanggal mulai yang tidak terlihat di layar adalah perkiraan.
- Jadwal berawalan `[Contoh]` (Januari 2027 dan seterusnya) adalah rekaan.
- Nama jenis pelatihan ditafsirkan dari warna di situs lama. Ubah di tabel `jenis`.

## Sebelum dipasang di internet

Pakai HTTPS dan buat pengguna MySQL khusus (jangan `root`). Belum ada verifikasi email atau fitur lupa kata sandi.
Kalau server memakai Nginx, blokir akses ke `inc/` dan `database/` secara manual karena `.htaccess` hanya berlaku di Apache.
