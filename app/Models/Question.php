<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    use HasFactory;

    /** Tingkat kesulitan: 1 mudah, 2 sedang, 3 susah. */
    public const TINGKAT = [
        1 => 'Mudah',
        2 => 'Sedang',
        3 => 'Susah',
    ];

    protected $fillable = [
        'topic_id',
        'tingkat',
        'pertanyaan',
        'penjelasan',
        'petunjuk',
    ];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    /** Empat pilihan jawaban soal ini. */
    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('urutan');
    }

    /** Pilihan yang benar. */
    public function correctOption(): ?QuestionOption
    {
        return $this->options()->where('benar', true)->first();
    }

    public function namaTingkat(): string
    {
        return self::TINGKAT[$this->tingkat] ?? 'Sedang';
    }
}
