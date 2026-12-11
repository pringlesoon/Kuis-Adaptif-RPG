<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CharacterController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PracticeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TopicController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Web — Kuis Adaptif RPG
|--------------------------------------------------------------------------
| F1 Daftar & masuk, F2 Buat karakter, F3 Beranda, F4 Pilih topik,
| F5 Latihan adaptif, F6 Ujian berwaktu, F7 Hasil & naik level,
| F8 Kemajuan & profil (halaman terpisah). Semua label memakai bahasa Indonesia.
*/

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('beranda')
        : redirect()->route('masuk');
});

// F1 — Daftar & masuk (hanya untuk tamu).
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'tampilMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk']);
    Route::get('/daftar', [AuthController::class, 'tampilDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar']);
});

Route::post('/keluar', [AuthController::class, 'keluar'])
    ->name('keluar')
    ->middleware('auth');

Route::middleware('auth')->group(function () {

    // F2 — Buat karakter (sekali di awal; nama & gaya bisa diubah lagi).
    Route::get('/karakter/buat', [CharacterController::class, 'buat'])->name('karakter.buat');
    Route::post('/karakter', [CharacterController::class, 'simpan'])->name('karakter.simpan');
    Route::get('/karakter/ubah', [CharacterController::class, 'ubah'])->name('karakter.ubah');
    Route::put('/karakter', [CharacterController::class, 'perbarui'])->name('karakter.perbarui');

    // Semua rute di bawah ini butuh karakter yang sudah dibuat.
    Route::middleware('karakter')->group(function () {

        // F3 — Beranda.
        Route::get('/beranda', [HomeController::class, 'index'])->name('beranda');

        // F4 — Pilih topik.
        Route::get('/topik', [TopicController::class, 'index'])->name('topik.index');
        Route::get('/topik/{topic:slug}', [TopicController::class, 'tampil'])->name('topik.tampil');

        // F5 — Latihan adaptif (per misi) + pengulangan soal salah.
        Route::post('/misi/{mission}/mulai', [PracticeController::class, 'mulai'])->name('misi.mulai');
        Route::get('/latihan/{attempt}', [PracticeController::class, 'tampil'])->name('latihan.tampil');
        Route::post('/latihan/{attempt}/jawab', [PracticeController::class, 'jawab'])->name('latihan.jawab');
        Route::post('/latihan/{attempt}/lanjut', [PracticeController::class, 'lanjut'])->name('latihan.lanjut');
        Route::post('/latihan/{attempt}/petunjuk', [PracticeController::class, 'petunjuk'])->name('latihan.petunjuk');
        Route::post('/latihan/{attempt}/nyawa', [PracticeController::class, 'nyawa'])->name('latihan.nyawa');
        Route::post('/latihan/{attempt}/waktu', [PracticeController::class, 'waktu'])->name('latihan.waktu');
        Route::post('/latihan/{attempt}/keluar', [PracticeController::class, 'keluar'])->name('latihan.keluar');

        // Pengulangan (spaced repetition) soal yang pernah salah.
        Route::get('/pengulangan', [ReviewController::class, 'index'])->name('pengulangan.index');
        Route::post('/pengulangan/mulai', [ReviewController::class, 'mulai'])->name('pengulangan.mulai');

        // F6 — Ujian berwaktu.
        Route::get('/ujian', [ExamController::class, 'index'])->name('ujian.index');
        Route::post('/ujian/mulai', [ExamController::class, 'mulai'])->name('ujian.mulai');
        Route::get('/ujian/{attempt}', [ExamController::class, 'tampil'])->name('ujian.tampil');
        Route::post('/ujian/{attempt}/jawab', [ExamController::class, 'jawab'])->name('ujian.jawab');
        Route::post('/ujian/{attempt}/kumpulkan', [ExamController::class, 'kumpulkan'])->name('ujian.kumpulkan');

        // F7 — Hasil & naik level.
        Route::get('/hasil/{attempt}', [PracticeController::class, 'hasil'])->name('hasil.tampil');

        // F8 — Kemajuan dan Profil, halaman terpisah.
        Route::get('/kemajuan', [ProgressController::class, 'index'])->name('kemajuan.index');
        Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    });
});
