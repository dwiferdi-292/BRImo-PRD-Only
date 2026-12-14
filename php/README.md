# Versi PHP + MySQL — Eksperimen A (PRD Only)

Folder ini menjalankan aplikasi yang sama dengan `src/index.html`, tetapi data diambil dari dan disimpan ke database MySQL. Tampilan dan alur tidak berubah.

## Isi folder

```
php/
├── index.php              halaman aplikasi (memuat ../src/index.html + data dari database)
├── config.php             pengaturan koneksi database
├── db.php                 koneksi PDO dan fungsi pengambil data
├── api/transaksi.php      API JSON: GET daftar transaksi, POST simpan/perbarui transaksi
└── database/brimo_transfer.sql   skema tabel + data contoh (fiktif)
```

## Yang disimpan di database

- Rekening tujuan yang dikenali (tabel `rekening`) dipakai untuk menampilkan nama penerima atau pesan "Rekening tidak ditemukan".
- Riwayat transaksi diambil dari tabel `transaksi`. Transaksi baru disimpan setelah verifikasi, dan status "Diproses" diperbarui menjadi "Berhasil" saat status diperiksa ulang.
- Semua nama dan nomor rekening fiktif. Tidak ada PIN, OTP, password, atau API bank.

## Cara menjalankan (XAMPP)

1. Salin seluruh repository ke `C:\xampp\htdocs\BRImo-PRD-Only` (folder `src/` dan `php/` harus tetap berdampingan).
2. Jalankan **Apache** dan **MySQL** dari XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin, pilih tab **Import**, lalu impor `php/database/brimo_transfer.sql`. Database `brimo_transfer` akan dibuat otomatis.
4. Jika user/password MySQL bukan `root` tanpa password, ubah `php/config.php`.
5. Buka http://localhost/BRImo-PRD-Only/php/

Alternatif tanpa XAMPP (PHP 8 + MySQL terpasang):

```bash
mysql -u root -p < php/database/brimo_transfer.sql
cd php
php -S localhost:8000
# buka http://localhost:8000
```

## API

| Metode | URL | Keterangan |
|---|---|---|
| GET | `api/transaksi.php` | Daftar riwayat transaksi (terbaru di atas) |
| POST | `api/transaksi.php` | Body JSON `{ref, acc, name, bank, type, amount, fee, note, time, status}`. Jika `ref` sudah ada, hanya status yang diperbarui |

Validasi server: nomor referensi berformat `XXX-0000000000`, nomor rekening 10–16 digit, nominal minimal Rp 10.000, status `Berhasil` atau `Diproses`, keterangan maksimal 40 karakter.

## Catatan

- Demo GitHub Pages tetap memakai versi statis (`src/index.html`) karena GitHub Pages tidak menjalankan PHP.
- Versi ini diuji lokal dengan PHP 8.3 dan MariaDB 10.11 (database bawaan XAMPP): halaman memuat data dari database, transaksi baru tersimpan, dan pembaruan status Diproses → Berhasil berjalan.

