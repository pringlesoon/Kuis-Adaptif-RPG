<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ReviewQueue extends Model
{
    protected $table = 'review_queue';

    protected $fillable = ['user_id', 'question_id', 'jumlah_salah', 'last_wrong_at'];

    protected $casts = ['last_wrong_at' => 'datetime'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}
