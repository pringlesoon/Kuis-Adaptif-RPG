<?php

namespace Database\Seeders;

use App\Models\Mission;
use App\Models\Topic;
use Illuminate\Database\Seeder;

class MissionSeeder extends Seeder
{
    /**
     * 3 misi per topik (F4). Misi berikut terbuka setelah
     * misi sebelumnya selesai.
     */
    public function run(): void
    {
        $misi = [
            1 => ['judul' => 'Misi 1 — Dasar', 'deskripsi' => 'Kenali konsep dasar topik ini lewat soal tingkat mudah.'],
            2 => ['judul' => 'Misi 2 — Menengah', 'deskripsi' => 'Latihan soal tingkat sedang: gabungkan konsep yang sudah dipelajari.'],
            3 => ['judul' => 'Misi 3 — Mahir', 'deskripsi' => 'Tantangan akhir: soal tingkat susah untuk menguji pemahamanmu.'],
        ];

        foreach (Topic::all() as $topic) {
            foreach ($misi as $nomor => $data) {
                Mission::updateOrCreate(
                    ['topic_id' => $topic->id, 'nomor' => $nomor],
                    ['judul' => $data['judul'], 'deskripsi' => $data['deskripsi']]
                );
            }
        }
    }
}
