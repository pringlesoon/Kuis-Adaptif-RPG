<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="color-scheme" content="light" />
    <link rel="icon" href="data:," />
    <title>Kuis Adaptif RPG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="/app.css">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
  </head>
  <body>
    <div id="app">

      <!-- ==================== LAYAR DAFTAR ==================== -->
      <section id="screen-daftar" class="screen">
        <div class="auth-wrap">
          <div class="auth-grid">
            <div class="auth-illus" id="illus-daftar" aria-hidden="true"></div>
            <div class="card auth-card">
              <h1>Buat akun</h1>
              <p class="auth-sub">Satu akun untuk semua latihan struktur data dan karakter RPG-mu.</p>
              <form id="form-daftar" novalidate>
                <div class="field">
                  <label for="d-nama">Nama lengkap</label>
                  <input id="d-nama" type="text" placeholder="Nama kamu" autocomplete="name" />
                  <p class="err-text hidden" id="err-d-nama"></p>
                </div>
                <div class="field">
                  <label for="d-email">Email</label>
                  <input id="d-email" type="email" placeholder="nama@email.com" autocomplete="email" />
                  <p class="err-text hidden" id="err-d-email"></p>
                </div>
                <div class="field">
                  <label for="d-sandi">Kata sandi</label>
                  <input id="d-sandi" type="password" placeholder="Buat kata sandi" autocomplete="new-password" />
                  <p class="hint-text">Minimal 6 karakter. Pakai yang mudah kamu ingat.</p>
                  <p class="err-text hidden" id="err-d-sandi"></p>
                </div>
                <button type="submit" class="btn btn-primary" id="btn-daftar">Daftar</button>
              </form>
              <p class="auth-foot">Sudah punya akun? <button class="link" id="ke-masuk">Masuk</button></p>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== LAYAR MASUK ==================== -->
      <section id="screen-masuk" class="screen hidden">
        <div class="auth-wrap">
          <div class="auth-grid">
            <div class="auth-illus" id="illus-masuk" aria-hidden="true"></div>
            <div class="card auth-card">
              <h1>Masuk</h1>
              <p class="auth-sub">Selamat datang kembali. Lanjutkan petualangan belajarmu.</p>
              <div class="notice-info hidden" id="masuk-notice"></div>
              <div class="form-error hidden" id="masuk-error"></div>
              <form id="form-masuk" novalidate>
                <div class="field">
                  <label for="m-email">Email</label>
                  <input id="m-email" type="email" placeholder="nama@email.com" autocomplete="email" />
                </div>
                <div class="field">
                  <div class="pw-row">
                    <label for="m-sandi">Kata sandi</label>
                    <button type="button" class="link" id="lupa-sandi" style="font-size:13.5px;">Lupa kata sandi?</button>
                  </div>
                  <input id="m-sandi" type="password" placeholder="Kata sandi kamu" autocomplete="current-password" />
                </div>
                <button type="submit" class="btn btn-primary" id="btn-masuk">Masuk</button>
              </form>
              <p class="auth-foot">Belum punya akun? <button class="link" id="ke-daftar">Daftar</button></p>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== LAYAR BUAT KARAKTER ==================== -->
      <section id="screen-karakter" class="screen hidden">
        <div class="wrap" style="max-width:1020px;">
          <h1 style="font-size:26px; font-weight:800; color:var(--teal);" id="karakter-judul">Buat karaktermu</h1>
          <p style="color:var(--gray); margin:4px 0 20px;" id="karakter-sub">Karakter dibuat sekali saja di awal. Nanti dia yang naik level setiap kamu belajar. Nama dan gaya masih bisa diubah lagi di Profil.</p>
          <div class="char-layout">
            <div class="preview-box card" style="box-shadow:var(--shadow);">
              <div id="preview-avatar"></div>
              <div class="preview-name" id="preview-nama">Karakter Kamu</div>
              <div class="preview-class" id="preview-kelas">Pilih kelas dulu yuk</div>
            </div>
            <div class="stack">
              <div class="card">
                <h2 style="font-size:17px; margin-bottom:12px;">Pilih avatar</h2>
                <div class="pick-grid" id="avatar-grid"></div>
              </div>
              <div class="card">
                <h2 style="font-size:17px; margin-bottom:12px;">Pilih kelas karakter</h2>
                <div class="class-grid" id="kelas-grid"></div>
              </div>
              <div class="card">
                <div class="field" style="margin-bottom:14px;">
                  <label for="k-nama">Nama karakter</label>
                  <input id="k-nama" type="text" maxlength="16" placeholder="Misalnya: Bima" />
                  <p class="hint-text"><span id="k-counter">0</span>/16 karakter</p>
                  <p class="err-text hidden" id="err-k-nama"></p>
                </div>
                <h3 style="font-size:15px; margin-bottom:10px;">Warna pakaian</h3>
                <div class="chips" id="warna-chips"></div>
              </div>
              <div id="karakter-actions">
                <button class="btn btn-primary" id="btn-simpan-karakter">Simpan dan mulai</button>
                <button class="btn btn-ghost" id="btn-lewati-karakter" style="width:100%; margin-top:10px;">Lewati dulu, pakai karakter bawaan</button>
              </div>
            </div>
          </div>
        </div>
      </section>

      <!-- ==================== APLIKASI UTAMA ==================== -->
      <div id="shell" class="hidden">
        <nav class="topnav" aria-label="Navigasi utama">
          <div class="topnav-inner" id="topnav-items"></div>
        </nav>
        <main class="wrap">

          <!-- BERANDA -->
          <section id="view-beranda">
            <div id="beranda-skeleton" class="stack">
              <div class="skel"><div class="skel-line" style="width:55%"></div><div class="skel-line" style="width:80%"></div><div class="skel-line" style="width:65%"></div></div>
              <div class="skel"><div class="skel-line" style="width:40%"></div><div class="skel-line" style="width:90%"></div></div>
              <div class="skel"><div class="skel-line" style="width:50%"></div><div class="skel-line" style="width:75%"></div></div>
            </div>
            <div id="beranda-isi" class="hidden">
              <div class="row-between" style="margin-bottom:14px;">
                <div>
                  <p class="greet" id="salam">Halo!</p>
                  <p class="greet-sub" id="salam-tanggal"></p>
                </div>
                <span class="streak-chip" id="streak-chip"></span>
              </div>
              <div class="card char-card" id="kartu-karakter" role="button" tabindex="0" aria-label="Buka halaman kemajuan dan profil"></div>
              <div class="stack" style="margin-top:16px;">
                <div class="card reminder-card hidden" id="kartu-pengulangan">
                  <div class="reminder-ic" id="pengulangan-ic"></div>
                  <div style="flex:1; min-width:200px;">
                    <h3 id="pengulangan-judul">Ada soal untuk diulang</h3>
                    <p id="pengulangan-teks"></p>
                  </div>
                  <button class="btn btn-primary btn-auto" id="btn-ulangi-sekarang">Ulangi sekarang</button>
                </div>
                <div class="card hidden" id="kartu-lanjut">
                  <div class="row-between">
                    <div>
                      <p style="color:var(--gray); font-size:13px; font-weight:700;">TERAKHIR DIPELAJARI</p>
                      <h3 style="font-size:17px;" id="lanjut-nama"></h3>
                      <p style="color:var(--gray); font-size:14px;" id="lanjut-teks"></p>
                    </div>
                    <button class="btn btn-secondary btn-auto" id="btn-lanjutkan">Lanjutkan</button>
                  </div>
                </div>
                <div class="card hidden" id="kartu-mulai">
                  <h3 style="font-size:17px; margin-bottom:4px;">Mulai dari topik pertama</h3>
                  <p style="color:var(--gray); font-size:14.5px; margin-bottom:14px;">Belum ada riwayat belajar. Topik Array adalah langkah awal yang paling pas untuk memulai.</p>
                  <button class="btn btn-primary" id="btn-mulai-array">Mulai Latihan Array</button>
                </div>
                <div class="shortcut-grid">
                  <button class="shortcut" id="sc-topik">
                    <span class="ic-box" style="background:var(--teal-soft); color:var(--teal);" data-ic="topik"></span>
                    <span><h3>Pilih Topik</h3><p>8 topik struktur data</p></span>
                  </button>
                  <button class="shortcut" id="sc-ujian">
                    <span class="ic-box" style="background:#FFEDD5; color:var(--orange-dark);" data-ic="ujian"></span>
                    <span><h3>Ujian Berwaktu</h3><p>10 soal, 10 menit</p></span>
                  </button>
                  <button class="shortcut" id="sc-kemajuan">
                    <span class="ic-box" style="background:var(--blue-soft); color:var(--blue);" data-ic="kemajuan"></span>
                    <span><h3>Kemajuan</h3><p>Lihat topik terlemahmu</p></span>
                  </button>
                  <button class="shortcut" id="sc-profil">
                    <span class="ic-box" style="background:#FAE8FF; color:var(--purple);" data-ic="profil"></span>
                    <span><h3>Profil</h3><p>Karakter, badge, akun</p></span>
                  </button>
                </div>
              </div>
            </div>
          </section>

          <!-- PILIH TOPIK -->
          <section id="view-topik" class="hidden">
            <h1 style="font-size:24px; font-weight:800;">Pilih topik untuk mulai latihan</h1>
            <p style="color:var(--gray); margin:4px 0 18px;" id="topik-ringkasan"></p>
            <div class="topic-grid" id="topic-grid"></div>
          </section>

          <!-- LATIHAN -->
          <section id="view-latihan" class="hidden">
            <div class="quiz-top">
              <button class="icon-btn" id="lat-keluar" aria-label="Keluar dari latihan"></button>
              <div class="grow">
                <div class="row-between" style="flex-wrap:nowrap;">
                  <span class="q-topic-name" id="lat-topik"></span>
                  <span class="q-meta" id="lat-posisi"></span>
                </div>
                <div class="bar-track" style="margin-top:7px;"><div class="bar-fill xp" id="lat-progress" style="width:0%"></div></div>
              </div>
            </div>
            <div id="lat-isi"></div>
          </section>

          <!-- UJIAN -->
          <section id="view-ujian" class="hidden">
            <div id="ujian-mulai">
              <h1 style="font-size:24px; font-weight:800;">Ujian berwaktu</h1>
              <p style="color:var(--gray); margin:4px 0 18px;">Uji pemahamanmu tanpa bantuan, seperti ujian sungguhan.</p>
              <div class="card">
                <div class="stack" style="gap:10px;" id="ujian-info"></div>
                <div style="border-top:1.5px solid #F7E9D7; margin-top:16px; padding-top:16px;">
                  <h3 style="font-size:15.5px; margin-bottom:8px;">Aturan singkat</h3>
                  <ul style="margin:0; padding-left:20px; color:var(--gray); font-size:14.5px; display:grid; gap:5px;">
                    <li>Tidak ada penjelasan dan tidak ada petunjuk selama ujian berlangsung.</li>
                    <li>Jawaban masih bisa diganti selama waktu belum habis dan belum dikumpulkan.</li>
                    <li>Soal yang ragu-ragu bisa ditandai dulu, lalu kembali lagi nanti.</li>
                    <li>Kalau waktu habis, jawaban terkumpul otomatis.</li>
                  </ul>
                </div>
                <button class="btn btn-primary" id="btn-mulai-ujian" style="margin-top:20px;">Mulai ujian</button>
              </div>
            </div>
            <div id="ujian-jalan" class="hidden">
              <div class="quiz-top">
                <button class="icon-btn" id="uji-keluar" aria-label="Keluar dari ujian"></button>
                <div class="grow">
                  <div class="row-between" style="flex-wrap:nowrap;">
                    <span class="q-topic-name">Ujian Struktur Data</span>
                    <span class="timer" id="uji-timer"></span>
                  </div>
                  <p class="q-meta" id="uji-posisi" style="margin-top:6px;"></p>
                </div>
              </div>
              <p class="hidden" id="uji-waktu-note" style="margin-bottom:12px; font-weight:600; font-size:14px;"></p>
              <div class="exam-layout">
                <div class="card navsoal" id="uji-nav" aria-label="Navigator soal"></div>
                <div>
                  <div id="uji-isi"></div>
                  <div class="quiz-actions">
                    <button class="btn btn-ghost" id="uji-sebelumnya">Sebelumnya</button>
                    <button class="btn btn-secondary" id="uji-berikutnya">Berikutnya</button>
                  </div>
                  <button class="btn btn-primary" id="uji-kumpulkan" style="margin-top:12px;">Kumpulkan</button>
                </div>
              </div>
            </div>
          </section>

          <!-- HASIL -->
          <section id="view-hasil" class="hidden">
            <div id="hasil-isi"></div>
          </section>

          <!-- KEMAJUAN / PROFIL -->
          <section id="view-kemajuan" class="hidden">
            <h1 style="font-size:24px; font-weight:800; margin-bottom:16px;">Kemajuan dan profil</h1>
            <div id="kemajuan-isi"></div>
          </section>

        </main>
        <nav class="bottomnav" id="bottomnav" aria-label="Navigasi utama"></nav>
      </div>

      <!-- Dialog -->
      <div class="overlay hidden" id="overlay">
        <div class="dialog" role="alertdialog" aria-modal="true" aria-labelledby="dlg-judul">
          <h2 id="dlg-judul"></h2>
          <p id="dlg-teks"></p>
          <div class="d-actions">
            <button class="btn btn-ghost" id="dlg-batal">Batal</button>
            <button class="btn btn-primary btn-auto" id="dlg-ya" style="flex:1;">Ya</button>
          </div>
        </div>
      </div>
      <div class="toast" id="toast" role="status"></div>
    </div>

    <script>window.catalog = <?php echo json_encode($catalog, 15, 512) ?>;</script><script src="/app.js"></script>
  </body>
</html>
<?php /**PATH C:\Users\ASUS\Herd\Kuis-Adaptif-RPG\resources\views/app.blade.php ENDPATH**/ ?>