<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $guarded = [];

    protected $casts = [
        'tanggal' => 'date',
        'penting' => 'boolean',
        'terbit' => 'boolean',
    ];

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function scopeUrut($query)
    {
        return $query
            ->orderByDesc('penting')
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
