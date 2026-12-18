# E-Learning SMK Negeri 2 Kota Mojokerto

Aplikasi E-Learning berbasis Laravel 13 dengan tiga peran: Admin, Guru, dan Murid.

## Persyaratan

- PHP 8.3 atau lebih baru dengan ekstensi Laravel (termasuk PDO SQLite untuk konfigurasi lokal).
- Composer 2.
- Node.js 20+ dan npm.

## Menjalankan di Windows (Laragon)

1. Ekstrak folder proyek ke `C:\laragon\www\elearning-smkn2`.
2. Buka terminal pada folder proyek.
3. Instal dependensi:

   ```bash
   composer install
   npm install
   ```

4. Buat file environment dan application key:

   ```bash
   copy .env.example .env
   php artisan key:generate
   ```

   Jika file `.env` sudah ada, jangan menimpanya; cukup jalankan `php artisan key:generate` bila `APP_KEY` masih kosong.

5. Buat file SQLite kosong jika belum tersedia, lalu jalankan migrasi dan seeder:

   ```bash
   # Windows PowerShell
   if (!(Test-Path database/database.sqlite)) { New-Item database/database.sqlite -ItemType File }
   ```

   ```bash
   # macOS / Linux
   touch database/database.sqlite
   ```

   ```bash

   ```bash
   php artisan migrate --seed
   php artisan storage:link
   npm run build
   ```

6. Jalankan aplikasi:

   ```bash
   php artisan serve
   ```

7. Buka `http://127.0.0.1:8000`.

Untuk memakai MySQL Laragon, ubah `DB_CONNECTION=mysql` dan isi `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, serta `DB_PASSWORD` pada `.env`, kemudian buat database kosong sebelum menjalankan migrasi.

## Akun demo lokal

| Peran | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |
| Guru | `guru` | `guru123` |
| Murid | `murid` | `murid123` |

Akun demo dibuat oleh seeder. Jangan gunakan password demo untuk lingkungan produksi. Hapus atau ganti akun demo sebelum aplikasi dipakai sungguhan.

## GitHub

Jangan unggah `.env`, database SQLite lokal, `vendor`, atau `node_modules`. File `.gitignore` sudah mengabaikan file-file tersebut. Unggah isi folder proyek (folder yang berisi `artisan` dan `composer.json`) sebagai root repository.

## Vercel (eksperimental untuk Laravel)

Repository ini menyertakan `vercel.json` dan `api/index.php` menggunakan runtime PHP komunitas `vercel-php@0.7.4`. Runtime tersebut bukan runtime resmi yang didukung Vercel. Penggunaan Laravel penuh di Vercel perlu diuji pada project dan akun Vercel Anda; konfigurasi ini bukan jaminan deployment berhasil.

Sebelum deploy:

1. Hubungkan repository GitHub ke Vercel.
2. Atur build command agar dependensi PHP dan aset frontend dibuat pada proses build, misalnya `composer install --no-dev --optimize-autoloader && npm install && npm run build` (hanya jika Composer tersedia di build environment yang dipakai).
3. Tambahkan environment variables produksi: `APP_ENV=production`, `APP_DEBUG=false`, `APP_KEY` (buat key baru dan simpan hanya di Vercel), `APP_URL`, `SESSION_DRIVER=cookie`, `SESSION_SECURE_COOKIE=true`, `APP_DEBUG=false`, serta kredensial database produksi.
4. Gunakan database MySQL/PostgreSQL terkelola yang dapat diakses dari Vercel. Jangan gunakan SQLite lokal untuk produksi serverless karena filesystem deployment tidak persisten.
5. Unggahan materi/tugas saat ini memakai disk lokal Laravel. Pada Vercel, file yang diunggah tidak dijamin tersimpan permanen. Untuk penggunaan nyata, pindahkan disk unggahan ke object storage persisten (misalnya layanan S3-compatible) sebelum menerima unggahan pengguna.
6. Gunakan HTTPS dan ganti semua password akun demo.

**Penting:** GitHub hanya menyimpan kode, bukan menjalankan Laravel. Vercel juga bukan database atau penyimpanan file. Untuk aplikasi sekolah yang membutuhkan login, database, dan unggahan file yang persisten, hosting Laravel/PHP dengan database dan storage persisten biasanya lebih sederhana dan stabil daripada serverless Vercel.

## Catatan pemeriksaan

- Route halaman nilai guru/murid tersedia pada `/modul/nilai`.
- `.env` berisi rahasia lokal dan tidak disertakan dalam paket.
- Jalankan pemeriksaan dan uji alur login, materi, tugas, kuis, penilaian, serta unggahan di lingkungan hosting sebelum digunakan.
