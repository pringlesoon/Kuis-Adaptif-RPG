<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Character extends Model
{
    use HasFactory;

    /** Tiga kelas karakter (F2). */
    public const KELAS = [
        'ksatria' => 'Ksatria',
        'penyihir' => 'Penyihir',
        'penjaga' => 'Penjaga',
    ];

    /** Pilihan avatar (emoji, tanpa aset gambar). */
    public const AVATAR = ['⚔️', '🛡️', '🪄', '🏹', '🐉', '🔮'];

    /** Pilihan warna pakaian. */
    public const WARNA = [
        '#F97316' => 'Oranye',
        '#0E7C7B' => 'Teal',
        '#2563EB' => 'Biru',
        '#A855F7' => 'Ungu',
        '#EC4899' => 'Merah muda',
        '#16A34A' => 'Hijau',
    ];

    protected $fillable = [
        'user_id',
        'avatar',
        'kelas',
        'nama',
        'warna_pakaian',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Nama kelas yang mudah dibaca. */
    public function namaKelas(): string
    {
        return self::KELAS[$this->kelas] ?? $this->kelas;
    }
}
