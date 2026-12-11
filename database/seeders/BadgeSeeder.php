<?php

namespace Database\Seeders;

use App\Models\Badge;
use Illuminate\Database\Seeder;

class BadgeSeeder extends Seeder
{
    /**
     * 8 lencana (F7). Syarat tiap lencana dicek di
     * App\Services\GameService::periksaLencana().
     */
    public function run(): void
    {
        $badges = [
            [
                'slug' => 'langkah-pertama',
                'nama' => 'Langkah Pertama',
                'deskripsi' => 'Menyelesaikan satu sesi latihan.',
                'ikon' => '👣',
                'kriteria' => 'Selesaikan 1 sesi latihan.',
            ],
            [
                'slug' => 'penjelajah',
                'nama' => 'Penjelajah',
                'deskripsi' => 'Mencoba latihan di minimal 4 topik berbeda.',
                'ikon' => '🧭',
                'kriteria' => 'Coba latihan di 4 topik.',
            ],
            [
                'slug' => 'sempurna',
                'nama' => 'Sempurna',
                'deskripsi' => 'Satu sesi latihan tanpa satu pun jawaban salah.',
                'ikon' => '💯',
                'kriteria' => 'Jawab benar semua soal dalam satu sesi latihan.',
            ],
            [
                'slug' => 'topik-tuntas',
                'nama' => 'Topik Tuntas',
                'deskripsi' => 'Menyelesaikan 3 misi dalam satu topik.',
                'ikon' => '🏆',
                'kriteria' => 'Selesaikan 3 misi satu topik.',
            ],
            [
                'slug' => 'lulus-ujian',
                'nama' => 'Lulus Ujian',
                'deskripsi' => 'Mendapat nilai ujian minimal 70.',
                'ikon' => '🎓',
                'kriteria' => 'Nilai ujian >= 70.',
            ],
            [
                'slug' => 'pengulangan-bersih',
                'nama' => 'Pengulangan Bersih',
                'deskripsi' => 'Sesi pengulangan selesai tanpa jawaban salah.',
                'ikon' => '✨',
                'kriteria' => 'Jawab benar semua soal dalam satu sesi pengulangan.',
            ],
            [
                'slug' => 'level-3',
                'nama' => 'Naik Level 3',
                'deskripsi' => 'Mencapai Level 3.',
                'ikon' => '⚔️',
                'kriteria' => 'Capai Level 3.',
            ],
            [
                'slug' => 'streak-7',
                'nama' => 'Streak 7',
                'deskripsi' => 'Belajar 7 hari beruntun.',
                'ikon' => '🔥',
                'kriteria' => 'Belajar 7 hari beruntun.',
            ],
        ];

        foreach ($badges as $badge) {
            Badge::updateOrCreate(['slug' => $badge['slug']], $badge);
        }
    }
}
