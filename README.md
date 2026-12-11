# Kuis Adaptif RPG — Laravel + MySQL
Project akhir PBK semester 7. Migrasi dari prototipe HTML asli: antarmuka dan mekanisme belajar JavaScript dipertahankan; akun, katalog soal dan kemajuan disimpan melalui Laravel ke MySQL.

## Instalasi Windows (XAMPP + Composer)
1. Instal PHP 8.2 atau lebih baru (misalnya XAMPP PHP 8.2), Composer 2, dan MySQL/MariaDB. Pastikan `php -v` dan `composer -V` berfungsi di terminal. Aktifkan ekstensi PHP pdo_mysql, mbstring, openssl, fileinfo, xml, curl dan zip sesuai kebutuhan Composer.
2. Ekstrak ZIP. Buka folder `kuis-rpg-laravel` di VS Code, lalu buka terminal di folder tersebut. Jalankan `composer install` (butuh internet).
3. Jalankan `copy .env.example .env` pada Command Prompt Windows (PowerShell: `Copy-Item .env.example .env`; Linux/macOS: `cp .env.example .env`).
4. Nyalakan MySQL di XAMPP. Buat database `kuis_rpg` di phpMyAdmin dengan collation utf8mb4_unicode_ci. Alternatif: `CREATE DATABASE kuis_rpg CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;`.
5. Sesuaikan DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD pada .env. Contoh XAMPP lokal memakai root tanpa password; jangan gunakan konfigurasi ini di server publik.
6. Jalankan berurutan:
   ```sh
   php artisan key:generate
   php artisan migrate --seed
   php artisan serve
   ```
7. Buka http://127.0.0.1:8000. Daftar akun baru. Jangan membuka Blade atau app.js langsung dari file explorer. Tidak perlu npm.

## Struktur
- `routes/web.php`: routing web dan endpoint JSON.
- `app/Http/Controllers/RpgController.php`: autentikasi session, validasi input, query database dan penyimpanan progres per pengguna.
- `resources/views/app.blade.php`: antarmuka asli.
- `public/app.js`, `public/app.css`: interaksi dan gaya asli.
- `database/migrations`: tabel users, player_progress, topics, questions.
- `database/catalog.json`: data asli 8 topik dan 48 soal.
- `database/seeders/DatabaseSeeder.php`: memasukkan katalog ke MySQL (dapat dijalankan ulang).

## Relasi data
users (1) — (0..1) player_progress; topics (1) — (N) questions. Progres, karakter, XP, badge dan penanda soal dikuasai/diulang berada di kolom JSON state. Katalog soal memakai tabel SQL terpisah. Password di-hash oleh Laravel dan tidak dikirim ke browser. Session menggunakan penyimpanan file Laravel; CSRF dan pembatasan request login/registrasi aktif.

## Checklist uji setelah instalasi
- Daftar akun, coba email duplikat, login dengan password salah dan benar.
- Buat karakter, edit nama/warna, refresh dan periksa karakter tetap ada.
- Latihan 5 soal; jawab benar/salah, cek adaptasi, petunjuk, nyawa dan XP.
- Selesaikan latihan; periksa badge, progres dan soal pengulangan.
- Ujian 10 soal; cek timer, penandaan, pengumpulan dan nilai.
- Ganti nama dan password; logout, login kembali, periksa progres.
- Daftar akun B; pastikan progres akun A tidak tampil di akun B.
- Periksa tabel di phpMyAdmin: 8 topics, 48 questions, users dan player_progress.

## Batasan penting
Ini migrasi prototipe untuk demo akademik, bukan sistem ujian berpengawasan. Penilaian/adaptasi tetap di JavaScript dan jawaban benar dikirim bersama katalog; pengguna yang memodifikasi browser dapat memanipulasi skor. Progres berupa snapshot JSON, bukan riwayat setiap percobaan; sesi aktif tidak dipulihkan setelah refresh. Gunakan satu tab per akun agar snapshot tidak saling menimpa. Streak masih tampilan statis dan reset password melalui email belum tersedia pada HTML asal. Akun lama dalam memori HTML tidak bisa diimpor otomatis. Font Poppins membutuhkan internet (ada fallback sistem). Pemeriksaan sintaks PHP dan JS dilakukan; instalasi dependency, pengujian database dan browser end-to-end belum dilakukan karena Composer dan driver MySQL tidak tersedia di lingkungan pembuatan. Jangan klaim aplikasi sudah lulus semua uji.

## Troubleshooting
- `could not find driver`: aktifkan extension=pdo_mysql di php.ini CLI (lihat `php --ini`).
- `Access denied`: cek username/password dan port MySQL di .env, lalu `php artisan config:clear`.
- `Unknown database`: buat database dulu.
- `No application encryption key`: jalankan `php artisan key:generate`.
- `419 Page Expired`: refresh halaman dan login ulang; gunakan host yang sama.
- `Table not found`: jalankan `php artisan migrate --seed`.
- Soal kosong: `php artisan db:seed`.
- Port 8000 terpakai: `php artisan serve --port=8001`, buka alamat yang ditampilkan.
- Cek `storage/logs/laravel.log` untuk diagnosis error server.
