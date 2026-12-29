<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tahapan extends Model
{
    protected $table = 'tahapans';

    protected $fillable = [
        'nama',
        'urutan',
        'lembaga_id',
        'deskripsi',
        'wajib',
        'tenggat',
    ];

    protected function casts(): array
    {
        return [
            'wajib' => 'boolean',
            'tenggat' => 'date',
        ];
    }

    public function lembaga(): BelongsTo
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function progres(): HasMany
    {
        return $this->hasMany(Progres::class, 'tahapan_id');
    }

    public function jadwal(): HasMany
    {
        return $this->hasMany(Jadwal::class, 'tahapan_id');
    }
}
