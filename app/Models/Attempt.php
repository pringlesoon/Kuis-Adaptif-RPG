<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Attempt extends Model
{
    protected $fillable = [
        'user_id', 'topic_id', 'type', 'status', 'question_ids', 'current_index',
        'tingkat_saat_ini', 'total_soal', 'benar', 'xp_earned', 'skor',
        'deadline', 'started_at', 'finished_at',
    ];

    protected $casts = [
        'question_ids' => 'array',
        'deadline' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function topic(): BelongsTo
    {
        return $this->belongsTo(Topic::class);
    }

    public function answers(): HasMany
    {
        return $this->hasMany(AttemptAnswer::class);
    }

    /** Soal yang sedang dikerjakan sekarang (atau null bila sesi habis). */
    public function soalSekarang(): ?Question
    {
        $ids = $this->question_ids ?? [];

        if (! isset($ids[$this->current_index])) {
            return null;
        }

        return Question::with('options')->find($ids[$this->current_index]);
    }
}
