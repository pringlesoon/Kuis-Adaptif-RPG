<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Topic extends Model
{
    protected $fillable = ['slug', 'nama', 'deskripsi', 'warna', 'latar', 'ikon'];

    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }
}
