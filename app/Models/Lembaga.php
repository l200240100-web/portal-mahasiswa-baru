<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lembaga extends Model
{
    protected $table = 'lembagas';

    protected $fillable = [
        'nama',
        'deskripsi',
        'kontak',
        'tautan',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function permintaanAkses(): HasMany
    {
        return $this->hasMany(PermintaanAkses::class);
    }
}
