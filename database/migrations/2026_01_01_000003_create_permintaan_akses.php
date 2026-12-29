<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('permintaan_akses', function (Blueprint $t) {
            $t->id();
            $t->string('name');
            $t->string('email');
            $t->string('password');
            $t->string('peran');
            $t->unsignedBigInteger('lembaga_id')->nullable();
            $t->string('status')->default('menunggu'); // menunggu | disetujui | ditolak
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('permintaan_akses');
    }
};
