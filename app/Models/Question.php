<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    /** Nama tingkat kesulitan. */
    public const TINGKAT = [1 => 'Mudah', 2 => 'Sedang', 3 => 'Susah'];

    protected $fillable = ['topic_id', 'tingkat', 'pertanyaan', 'penjelasan', 'tips'];

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function options(): HasMany
    {
        return $this->hasMany(QuestionOption::class)->orderBy('urutan');
    }

    public function namaTingkat(): string
    {
        return self::TINGKAT[$this->tingkat] ?? 'Sedang';
    }
}
