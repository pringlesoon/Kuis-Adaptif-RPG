# Kuis Adaptif RPG

Aplikasi web **Kuis Adaptif Berbasis RPG untuk Pembelajaran Struktur Data** — Proyek Akhir mata kuliah Pengajaran Berbantuan Komputer (PBK), Zhambov Group, Teknik Informatika Universitas YARSI. Dibangun dengan **Laravel 12 + MySQL** (sesuai proposal mini BAB III 3.3).

> Prototipe HTML awal (`Kuis Adaptif RPG.html`, 125 KB) tetap tersimpan di repo ini sebagai arsip — aplikasi Laravel di bawah ini adalah hasil penyesuaian sistem sesuai proposal. Tampilan mengikuti desain Figma kelompok (tema terang peach, font Nunito, aksen teal dan oranye).

## Fitur (sesuai proposal Tabel 4.1)

- **F1 Daftar & masuk** — auth Laravel standar, kata sandi di-hash, pesan validasi Bahasa Indonesia.
- **F2 Buat & ubah karakter** — avatar, 1 dari 3 kelas (Ksatria Array, Penyihir Pointer, Penjaga Tree), nama, warna pakaian. Karakter bisa diubah lagi lewat menu akun.
- **F3 Beranda** — sapaan, level & XP, streak, kartu pengulangan soal, target berikutnya, progres 8 topik.
- **F4 Pilih topik** — 8 topik (array, string, matriks, pointer dan node, linked list, stack dan queue, tree, graph); tiap topik 3 misi, misi berikut terbuka setelah misi sebelumnya selesai.
- **F5 Latihan adaptif** — 10 soal per misi; kesulitan menyesuaikan jawaban (lihat aturan di bawah); penjelasan tiap jawaban; soal salah masuk daftar pengulangan; 3 nyawa; 3 skill (Petunjuk, Nyawa Tambahan, Waktu Ekstra). Keluar di tengah sesi meminta konfirmasi dan sesi dibatalkan.
- **F6 Ujian berwaktu** — 8 soal, tepat 1 soal acak dari tiap topik, hitung mundur 8 menit (ditambah bank waktu dari skill Waktu Ekstra), tanpa penjelasan, tanpa skill. Jawaban langsung tersimpan dan tidak bisa diubah. Lulus bila nilai minimal 70.
- **F7 Hasil & naik level** — nilai, jawaban benar, XP yang didapat, total XP, kenaikan level, lencana baru, dan daftar soal yang masuk pengulangan.
- **F8 Kemajuan & profil** — penguasaan tiap topik, statistik (total soal, ketepatan, streak), dan 8 lencana.

Di luar F1–F8, sistem juga punya halaman **Pengulangan** (mengulang soal yang pernah salah), menu akun di header (Ubah Karakter, Kemajuan, Keluar), dan halaman error Bahasa Indonesia (403, 404, 405, 419, 500, 503) bertema aplikasi.

## Cara kerja sistem

**Alur pengguna:** daftar → buat karakter → beranda → pilih topik → kerjakan misi latihan → soal yang salah masuk pengulangan → ujian berwaktu → hasil, XP, dan lencana → pantau di halaman kemajuan.

**Adaptasi kesulitan (F5):** soal pertama selalu tingkat sedang. Jawaban benar menaikkan target satu tingkat (maksimal susah), jawaban salah menurunkannya satu tingkat (minimal mudah). Soal berikutnya dipilih yang tingkatnya tidak melompat lebih dari satu tingkat dari soal terakhir dan sedekat mungkin dengan target, jadi kesulitan bergerak bertahap. Klik opsi langsung menjawab — tidak ada tombol periksa.

**Skill latihan:** Petunjuk menampilkan petunjuk soal (3 kali per sesi). Nyawa Tambahan memberi kesempatan menjawab ulang soal yang baru salah, pilihan yang salah ditutup, dan XP soal itu menjadi setengah (3 nyawa per sesi). Waktu Ekstra menyimpan +1 menit untuk ujian berikutnya (2 kali per sesi).

**XP & level:** soal mudah 10 XP, sedang 15 XP, susah 20 XP (setengah bila nyawa dipakai di soal itu). Naik dari Level 1 ke 2 butuh **200 XP**, lalu +50 XP tiap level berikutnya. Total XP dihitung dari jumlah XP semua sesi yang selesai, jadi angka di beranda, hasil, dan kemajuan selalu sama.

**Penguasaan topik:** 50% dari misi yang selesai (dari 3 misi) ditambah 50% dari soal unik yang sudah dikuasai (dijawab benar) di topik itu. Contoh: misi 1 selesai dengan 8 dari 10 soal benar menghasilkan penguasaan sekitar 30%.

**Pengulangan:** soal yang dijawab salah masuk antrean pengulangan dan tetap di sana sampai dijawab benar di sesi pengulangan. Soal ujian yang kosong juga masuk antrean. Jumlah antrean terlihat di beranda dan halaman pengulangan.

**Lencana (8):** Langkah Pertama, Penjelajah, Sempurna, Topik Tuntas, Lulus Ujian, Pengulangan Bersih, Naik Level 3, Streak 7.

## Bank soal

240 soal — 30 per topik (10 per tingkat kesulitan: mudah, sedang, susah). 48 soal berasal persis dari prototipe HTML, 192 soal tambahan dalam format yang sama. Tiap soal punya 4 pilihan, kunci, penjelasan, dan petunjuk. Kode di dalam teks soal ditampilkan dengan huruf monospace.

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
- `app/Http/Controllers` — Auth (daftar/masuk/keluar), Character (buat/ubah karakter), Home (beranda), Topic (topik & misi), Practice (latihan + hasil), Review (pengulangan), Exam (ujian), Progress (kemajuan).
- `app/Services/GameService.php` — aturan main: XP, level, streak, lencana, penguasaan topik, antrean pengulangan.
- `database/migrations` + `database/seeders` — skema MySQL dan data awal (8 topik, 3 misi per topik, 240 soal, 8 lencana).
- `resources/views` — Blade bertema terang sesuai Figma, termasuk `errors/` untuk halaman error Bahasa Indonesia.
- `public/css/app.css`, `public/js/app.js` — gaya tampilan dan hitung mundur ujian.

## Status pengujian

Aplikasi sudah dijalankan dan diuji manual di Herd (11 Desember 2026): daftar, masuk, buat/ubah karakter, beranda, topik, latihan satu misi penuh, pengulangan, ujian, hasil, kemajuan, keluar-masuk, dan halaman 404 — semua lolos, termasuk pemeriksaan konsistensi total XP antarhalaman dan komposisi ujian satu soal per topik.

Belum ada automated test (PHPUnit/Pest). Uji fungsi dilakukan manual sesuai checklist fitur (Farel, evaluator), dan uji ke pengguna (minimal 10 orang) dijadwalkan 25 Desember 2026–1 Januari 2027.

Yang belum ada di sistem: lupa kata sandi dan pengaturan akun — keduanya di luar cakupan F1–F8 proposal.