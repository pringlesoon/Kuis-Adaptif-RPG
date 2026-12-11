<?php

namespace Database\Seeders;

use App\Models\Badge;
use App\Models\Question;
use App\Models\Topic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

/**
 * Seed 8 topik + 48 soal dari katalog prototipe HTML
 * (database/data/catalog.json — sumber yang sama dengan migrasi
 * prototipe di branch main repo grup).
 *
 * Format katalog: {TOPIK: [{id, nama, desc, warna, latar, ikon}],
 * BANK: {slug_topik: [[tingkat, pertanyaan, [opsi...], indeks_benar,
 * penjelasan, tips], ...]}}, tingkat 1 mudah, 2 sedang, 3 susah.
 */
class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $katalog = json_decode(
            File::get(database_path('data/catalog.json')),
            true,
            512,
            JSON_THROW_ON_ERROR
        );

        foreach ($katalog['TOPIK'] as $t) {
            $topic = Topic::updateOrCreate(
                ['slug' => $t['id']],
                [
                    'nama' => $t['nama'],
                    'deskripsi' => $t['desc'],
                    'warna' => $t['warna'],
                    'latar' => $t['latar'],
                    'ikon' => $t['ikon'],
                ]
            );

            foreach ($katalog['BANK'][$t['id']] as $s) {
                [$tingkat, $pertanyaan, $opsi, $benar, $penjelasan, $tips] = $s;

                $question = Question::updateOrCreate(
                    ['topic_id' => $topic->id, 'pertanyaan' => $pertanyaan],
                    [
                        'tingkat' => $tingkat,
                        'penjelasan' => $penjelasan,
                        'tips' => $tips,
                    ]
                );

                $question->options()->delete();

                foreach ($opsi as $i => $teks) {
                    $question->options()->create([
                        'teks' => $teks,
                        'benar' => $i === $benar,
                        'urutan' => $i,
                    ]);
                }
            }
        }

        // 8 lencana pencapaian.
        $lencana = [
            ['langkah-pertama', 'Langkah Pertama', 'Menyelesaikan satu sesi latihan.', '👣'],
            ['penjelajah', 'Penjelajah', 'Mencoba minimal 4 topik berbeda.', '🗺️'],
            ['sempurna', 'Sempurna', 'Satu sesi latihan tanpa jawaban salah.', '💯'],
            ['topik-tuntas', 'Topik Tuntas', 'Menguasai semua soal dalam satu topik.', '🎯'],
            ['lulus-ujian', 'Lulus Ujian', 'Nilai ujian minimal 70.', '🎓'],
            ['pengulangan-bersih', 'Pengulangan Bersih', 'Sesi pengulangan tanpa jawaban salah.', '🧹'],
            ['level-3', 'Naik Level 3', 'Mencapai Level 3.', '⬆️'],
            ['streak-7', 'Streak 7', 'Belajar 7 hari beruntun.', '🔥'],
        ];

        foreach ($lencana as [$slug, $nama, $deskripsi, $ikon]) {
            Badge::updateOrCreate(
                ['slug' => $slug],
                ['nama' => $nama, 'deskripsi' => $deskripsi, 'ikon' => $ikon]
            );
        }
    }
}
