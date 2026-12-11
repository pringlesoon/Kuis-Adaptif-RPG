<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * 8 topik struktur data (F4, sesuai proposal BAB II 2.2).
     */
    public function run(): void
    {
        $topics = [
            [
                'slug' => 'array',
                'nama' => 'Array',
                'deskripsi' => 'Kumpulan elemen sejenis yang tersimpan berurutan di memori dan diakses lewat indeks.',
                'ikon' => '🗂️',
                'urutan' => 1,
            ],
            [
                'slug' => 'string',
                'nama' => 'String',
                'deskripsi' => 'Rangkaian karakter: cara menyimpan, menggabung, dan mengolah teks.',
                'ikon' => '🔤',
                'urutan' => 2,
            ],
            [
                'slug' => 'matriks',
                'nama' => 'Matriks',
                'deskripsi' => 'Array dua dimensi: baris dan kolom untuk data berbentuk tabel.',
                'ikon' => '🔢',
                'urutan' => 3,
            ],
            [
                'slug' => 'pointer',
                'nama' => 'Pointer dan Node',
                'deskripsi' => 'Alamat memori dan simpul: dasar cara data saling terhubung.',
                'ikon' => '📍',
                'urutan' => 4,
            ],
            [
                'slug' => 'linkedlist',
                'nama' => 'Linked List',
                'deskripsi' => 'Simpul yang saling menunjuk: tambah dan hapus tanpa menggeser semuanya.',
                'ikon' => '🔗',
                'urutan' => 5,
            ],
            [
                'slug' => 'stackqueue',
                'nama' => 'Stack dan Queue',
                'deskripsi' => 'LIFO dan FIFO: tumpukan dan antrean dalam kehidupan sehari-hari.',
                'ikon' => '📚',
                'urutan' => 6,
            ],
            [
                'slug' => 'tree',
                'nama' => 'Tree',
                'deskripsi' => 'Struktur bercabang: akar, anak, dan cara menelusuri pohon.',
                'ikon' => '🌳',
                'urutan' => 7,
            ],
            [
                'slug' => 'graph',
                'nama' => 'Graph',
                'deskripsi' => 'Simpul dan sisi: memodelkan jaringan, peta, dan hubungan.',
                'ikon' => '🕸️',
                'urutan' => 8,
            ],
        ];

        foreach ($topics as $topic) {
            Topic::updateOrCreate(['slug' => $topic['slug']], $topic);
        }
    }
}
