<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserProgress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'total_xp',
        'level',
        'streak',
        'last_activity_date',
        'bank_waktu_menit',
        'topics',
    ];

    protected function casts(): array
    {
        return [
            'last_activity_date' => 'date',
            'topics' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
