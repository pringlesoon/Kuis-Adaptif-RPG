<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'nama',
        'deskripsi',
        'ikon',
        'urutan',
    ];

    /** Tiga misi per topik (F4). */
    public function missions(): HasMany
    {
        return $this->hasMany(Mission::class)->orderBy('nomor');
    }

    /** Bank soal topik ini. */
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
