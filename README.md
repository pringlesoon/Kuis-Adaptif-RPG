# Kuis-Adaptif-RPG

Aplikasi web **Kuis Adaptif Berbasis RPG untuk Pembelajaran Struktur Data** — Proyek Akhir mata kuliah Pengajaran Berbantuan Komputer (PBK), Zhambov Group, Teknik Informatika Universitas YARSI. Dibangun dengan **Laravel 12 + MySQL** (sesuai proposal mini BAB III 3.3).

> Prototipe HTML awal (`Kuis Adaptif RPG.html`, 125 KB) tetap tersimpan di repo ini sebagai arsip — aplikasi Laravel di bawah ini adalah hasil penyesuaian sistem sesuai proposal.

## Fitur (sesuai proposal Tabel 4.1)

- **F1 Daftar & masuk** — auth Laravel standar, kata sandi di-hash.
- **F2 Buat karakter** — avatar, 1 dari 3 kelas (Ksatria, Penyihir, Penjaga), nama, warna pakaian. Dibuat sekali di awal.
- **F3 Beranda** — sapaan, level & XP, progres 8 topik, streak.
- **F4 Pilih topik** — 8 topik (array, string, matriks, pointer dan node, linked list, stack dan queue, tree, graph); tiap topik 3 misi, misi berikut terbuka setelah misi sebelumnya selesai.
- **F5 Latihan adaptif** — 10 soal per misi; kesulitan adaptif (mulai tingkat 2, benar +1 maks 3, salah −1 min 1); penjelasan tiap jawaban; soal salah masuk daftar pengulangan (spaced repetition); 3 nyawa; 3 skill (Petunjuk, Nyawa Tambahan, Waktu Ekstra).
- **F6 Ujian berwaktu** — 8 soal (1 soal acak dari tiap topik), hitung mundur 8 menit, tanpa penjelasan, tanpa skill. Lulus bila nilai minimal 70.
- **F7 Hasil & naik level** — nilai, jawaban benar, XP, kenaikan level, lencana.
- **F8 Kemajuan & profil** — statistik per topik, lencana, streak.

**Aturan XP & level:** mudah 10 XP, sedang 15 XP, susah 20 XP (setengah bila nyawa dipakai di soal itu). Naik dari Level 1 ke 2 butuh **200 XP**, lalu +50 XP tiap level berikutnya. **Lencana (8):** Langkah Pertama, Penjelajah, Sempurna, Topik Tuntas, Lulus Ujian, Pengulangan Bersih, Naik Level 3, Streak 7.

## Bank soal

240 soal — 30 per topik (10 per tingkat kesulitan: mudah, sedang, susah). 48 soal berasal persis dari prototipe HTML, 192 soal tambahan dalam format yang sama. Tiap soal punya 4 pilihan, kunci, penjelasan, dan petunjuk.

> **Rekal (desainer pembelajaran) tetap perlu mereview keseluruhan bank soal sebelum uji coba ke pengguna.**

## Cara menjalankan (Windows / Herd)

Persyaratan: PHP 8.2+, Composer, MySQL (via Herd / Laragon / XAMPP). Situs lokal: `http://kuis-adaptif-rpg.test`.

1. Tarik kode terbaru:
   ```bash
   git pull origin main
   ```
2. Masuk ke folder proyek, lalu salin `.env.example` menjadi `.env`:
   ```bash
   copy .env.example .env
   ```
3. Sesuaikan `DB_PASSWORD` di `.env` dengan MySQL lokalmu bila perlu (bawaan: `DB_USERNAME=root`, `DB_PASSWORD=` kosong).
4. Buat database `kuis_adaptif_rpg` di MySQL (misalnya lewat phpMyAdmin atau HeidiSQL).
5. Pasang dependensi lalu siapkan aplikasi:
   ```bash
   composer install
   php artisan key:generate
   php artisan migrate --seed
   ```
6. Daftarkan situs `kuis-adaptif-rpg.test` di Herd (arahkan ke folder proyek ini), lalu buka `http://kuis-adaptif-rpg.test` di browser.

Catatan: file `.env` **tidak** ikut ter-commit (sudah masuk `.gitignore`) — tiap mesin memakai `.env`-nya sendiri.

## Struktur proyek

- `app/Models` — User, Character, Topic, Mission, Question, QuestionOption, UserProgress, Attempt, Badge, UserBadge, ReviewQueue.
- `app/Http/Controllers` — Auth, Character, Home (beranda), Topic, Practice (latihan + pengulangan), Exam (ujian), Progress (kemajuan).
- `app/Services/GameService.php` — aturan main: XP, level, streak, lencana, progres topik.
- `database/migrations` + `database/seeders` — skema MySQL dan data awal (8 topik, 3 misi per topik, 240 soal, 8 lencana).
- `resources/views` — Blade (tema SDS Dark, font Nunito, aksen oranye/teal).
- `public/css/app.css`, `public/js/app.js` — gaya dan hitung mundur ujian.

## Yang belum diverifikasi

- Aplikasi ini **belum dijalankan / dites di Herd** — tidak ada PHP di mesin pembangunan. Setelah `migrate --seed`, cek: daftar → buat karakter → beranda → latihan satu misi → ujian → hasil → kemajuan.
- Belum ada automated test (PHPUnit/Pest). Uji fungsi dilakukan manual sesuai checklist fitur (Farel, evaluator).
