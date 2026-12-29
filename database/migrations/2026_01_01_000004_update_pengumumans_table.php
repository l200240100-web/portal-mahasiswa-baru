<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pengumumans', function (Blueprint $t) {
            $t->date('tanggal')->nullable();       // tanggal upload (bisa diatur sendiri)
            $t->string('link')->nullable();         // tautan terkait
            $t->longText('foto')->nullable();       // foto sampul (disimpan sebagai data URL)
        });
    }

    public function down(): void
    {
        Schema::table('pengumumans', function (Blueprint $t) {
            $t->dropColumn(['tanggal', 'link', 'foto']);
        });
    }
};
