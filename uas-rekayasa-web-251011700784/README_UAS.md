# UAS Rekayasa Web - Sistem Informasi Agenda Kegiatan

Aplikasi ini dibuat untuk kategori **Data Agenda Kegiatan**. Fitur utama:
- Halaman publik untuk melihat daftar agenda tanpa login.
- Login dan logout admin menggunakan tabel `users` (username dan password).
- Proteksi halaman admin dengan middleware dan pemeriksaan role.
- CRUD agenda: tambah, daftar, detail, edit, dan hapus.
- Kolom: ID Agenda, Gambar, Nama Kegiatan, Tanggal Kegiatan, Lokasi, Penyelenggara.
- Validasi input dan upload gambar (JPG/JPEG/PNG/WEBP, maksimal 2 MB).
- Pencarian, pengurutan, dan pagination tabel menggunakan DataTables.
- Export laporan agenda ke PDF.

## Persyaratan
- PHP 8.3 atau lebih baru beserta ekstensi Laravel yang diperlukan (termasuk `fileinfo`, `mbstring`, `openssl`, `pdo_mysql`, dan `gd` untuk pengujian upload gambar).
- Composer.
- MySQL/MariaDB (misalnya melalui Laragon).
- Browser modern.

## Cara menjalankan di Laragon (Windows)
1. Ekstrak folder project ke `C:\laragon\www\uas-rekayasa-web-251011700784`.
2. Jalankan Laragon dan aktifkan Apache/Nginx serta MySQL.
3. Buat database bernama `db_uas_251011700784` melalui phpMyAdmin.
4. Salin `.env.example` menjadi `.env`.
5. Pastikan bagian database di `.env` seperti berikut:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=db_uas_251011700784
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   Sesuaikan username/password MySQL jika berbeda.
6. Buka terminal pada folder project, lalu jalankan:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   php artisan storage:link
   ```
7. Jalankan aplikasi:
   ```bash
   php artisan serve
   ```
8. Buka `http://127.0.0.1:8000`.

## Akun awal admin
- Username: `admin`
- Password: `Admin123!`

Ganti password awal setelah berhasil masuk dan jangan gunakan akun contoh ini pada server publik.

## Pengujian
Jalankan:
```bash
php artisan test
```
Pengujian fitur mencakup halaman publik, autentikasi, pembatasan akses admin, CRUD, validasi, dan export PDF.

## Catatan keamanan
- File `.env` sengaja tidak disertakan dalam arsip distribusi. Buat dari `.env.example` dan buat APP_KEY baru dengan `php artisan key:generate`.
- Jangan mengunggah `.env`, kredensial database, atau APP_KEY ke GitHub.
- Folder `storage` dan `bootstrap/cache` harus dapat ditulis oleh PHP.
- `php artisan storage:link` diperlukan agar gambar upload dapat diakses melalui browser.
