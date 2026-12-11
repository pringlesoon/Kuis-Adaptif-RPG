<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Atribut yang bisa diisi massal.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Karakter RPG pengguna (satu pengguna satu karakter). */
    public function character(): HasOne
    {
        return $this->hasOne(Character::class);
    }

    /** Progres permainan pengguna (XP, level, streak). */
    public function progress(): HasOne
    {
        return $this->hasOne(UserProgress::class);
    }

    /** Semua sesi latihan / ujian / pengulangan pengguna. */
    public function attempts(): HasMany
    {
        return $this->hasMany(Attempt::class);
    }

    /** Lencana yang sudah dibuka pengguna. */
    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')->withTimestamps();
    }

    /** Antrean soal yang perlu diulang (spaced repetition). */
    public function reviewQueue(): HasMany
    {
        return $this->hasMany(ReviewQueue::class);
    }
}
