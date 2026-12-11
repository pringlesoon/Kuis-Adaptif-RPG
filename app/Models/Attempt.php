<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Attempt extends Model
{
    use HasFactory;

    /** Jenis sesi: latihan (per misi), ujian, pengulangan. */
    public const TIPE = ['latihan', 'ujian', 'pengulangan'];

    /** Status sesi. */
    public const STATUS = ['berlangsung', 'selesai', 'dibatalkan'];

    protected $fillable = [
        'user_id',
        'mission_id',
        'type',
        'status',
        'state',
        'score',
        'xp_earned',
        'correct_count',
        'total_count',
        'started_at',
        'finished_at',
    ];

    protected function casts(): array
    {
        return [
            'state' => 'array',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Misi yang dilatih (null untuk ujian & pengulangan). */
    public function mission(): BelongsTo
    {
        return $this->belongsTo(Mission::class);
    }

    public function sedangBerlangsung(): bool
    {
        return $this->status === 'berlangsung';
    }

    /** Sisa detik ujian (null bila bukan ujian). */
    public function sisaDetikUjian(): ?int
    {
        if ($this->type !== 'ujian') {
            return null;
        }

        $deadline = $this->state['deadline'] ?? null;

        if (! $deadline) {
            return null;
        }

        return max(0, (int) (\Carbon\Carbon::parse($deadline)->timestamp - now()->timestamp));
    }
}
