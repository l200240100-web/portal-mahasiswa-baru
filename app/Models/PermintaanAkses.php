<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PermintaanAkses extends Model
{
    protected $table = 'permintaan_akses';
    protected $guarded = [];
    protected $hidden = ['password'];

    public function lembaga() { return $this->belongsTo(Lembaga::class); }
}
