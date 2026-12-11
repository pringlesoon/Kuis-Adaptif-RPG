# Kuis Adaptif RPG — Laravel + MySQL

Konversi prototipe HTML Kuis Adaptif RPG (9 layar, 8 topik struktur data,
48 soal) menjadi aplikasi Laravel 12 + MySQL. Ditulis ulang dari nol dengan
struktur Laravel yang benar (bukan salinan migrasi satu-controller di branch
`main` repo grup).

## Fitur (F1–F8)

| Kode | Fitur | Rute |
|------|-------|------|
| F1 | Daftar & masuk | `/daftar`, `/masuk` |
| F2 | Buat karakter (nama, kelas, avatar, warna) | `/karakter/buat`, `/karakter/ubah` |
| F3 | Beranda | `/beranda` |
| F4 | Pilih topik (8 topik) | `/topik`, `/topik/{slug}` |
| F5 | Latihan adaptif (5 soal/sesi, kesulitan naik/turun) + pembahasan + XP | `/latihan/{attempt}` |
| F5 | Pengulangan soal yang pernah salah | `/pengulangan` |
| F6 | Ujian berwaktu (10 soal, 10 menit) | `/ujian` |
| F7 | Hasil & naik level | `/hasil/{attempt}` |
| F8 | Kemajuan (statistik saja) | `/kemajuan` |
| F8 | Profil (kartu karakter, akun, Level/XP/streak) | `/profil` |

Aturan main: XP Mudah 10, Sedang 15, Susah 20. Level 1→2 butuh 200 XP,
lalu +50 XP tiap level. 8 lencana pencapaian.

## Menjalankan di laptop (Windows + Laravel Herd)

```powershell
cd C:\Users\<nama-kamu>\Herd\Kuis-Adaptif-RPG-Laravel
copy .env.example .env
php artisan key:generate
```

Buat database `kuis_rpg` di MySQL Herd (Herd → Services → MySQL → buka
phpMyAdmin atau jalankan `mysql -uroot -e "CREATE DATABASE kuis_rpg;"`),
lalu:

```powershell
php artisan migrate --seed
```

Buka `http://kuis-adaptif-rpg-laravel.test` (nama situs mengikuti nama folder
di Herd). Daftar akun baru, buat karakter, lalu mulai latihan.

`.env.example` sudah berisi konfigurasi MySQL yang benar
(`DB_CONNECTION=mysql`, `DB_DATABASE=kuis_rpg`, `DB_USERNAME=root`,
tanpa kata sandi — bawaan MySQL Herd). Sesuaikan `DB_PASSWORD` bila MySQL
di laptopmu memakai kata sandi.

Alternatif tanpa Herd:

```powershell
php artisan serve
# buka http://127.0.0.1:8000
```

## Struktur penting

- `app/Services/GameService.php` — aturan XP, level, streak, lencana.
- `app/Http/Controllers/` — Auth, Character, Home, Topic, Practice,
  Exam, Review, Progress, Profile.
- `app/Http/Middleware/PastikanKarakter.php` — mengharuskan karakter
  sebelum masuk beranda/latihan/ujian/kemajuan/profil.
- `database/data/catalog.json` — bank soal (8 topik, 48 soal) dari
  prototipe; di-seed oleh `database/seeders/KatalogSeeder.php`.
- `bootstrap/app.php` — tamu diarahkan ke rute `masuk`
  (`redirectGuestsTo`), karena aplikasi memakai nama rute `masuk`,
  bukan `login` bawaan Laravel.

## Catatan

- Tidak ada git remote di folder ini; ini salinan lokal untuk
  dikembangkan/dipindahkan sendiri oleh Tegar.
- Jangan commit `.env` dan `vendor/` bila nanti di-push ke repo.
