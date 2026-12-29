<?php

namespace App\Providers;

use Illuminate\Support\Carbon;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Nama bulan dan hari dalam bahasa Indonesia (Carbon sudah punya terjemahannya)
        Carbon::setLocale('id');
    }
}
