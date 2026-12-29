
<?php

use App\Http\Controllers\{
    AksesController,
    AuthController,
    DashboardController,
    FaqController,
    InfoController,
    JadwalController,
    LembagaController,
    PenggunaController,
    PengumumanController,
    ProgresController,
    TahapanController
};

use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

// ---------- Tamu (belum login) ----------
Route::middleware('guest')->group(function () {

    // LOGIN
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    // REGISTER MAHASISWA BARU
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // AKSES STAF
    Route::get('/akses-staff', [AuthController::class, 'showStaf'])
        ->name('akses-staff.form');

    Route::post('/akses-staff', [AuthController::class, 'requestStaf'])
        ->name('akses-staff.kirim');
});


// ---------- Sudah login ----------
Route::middleware('auth')->group(function () {

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // ---------- PERAN ADMIN ----------
    // Pengguna, Lembaga, FAQ, Permintaan Akses

    Route::middleware(RoleMiddleware::class . ':admin')->group(function () {

        Route::resource('pengguna', PenggunaController::class)
            ->except('show');

        Route::resource('lembaga', LembagaController::class)
            ->except('show');

        Route::resource('faq', FaqController::class)
            ->except('show');

        // PERMINTAAN AKSES STAF
        Route::get('/permintaan-akses', [AksesController::class, 'index'])
            ->name('akses-staff.daftar');

        Route::post('/permintaan-akses/{permintaan}/setujui', [AksesController::class, 'setujui'])
            ->name('akses-staff.setujui');

        Route::post('/permintaan-akses/{permintaan}/tolak', [AksesController::class, 'tolak'])
            ->name('akses-staff.tolak');
    });


    // ---------- PERAN PANITIA DAN ADMIN ----------
    // Tahapan, Jadwal, Pengumuman

    Route::middleware(RoleMiddleware::class . ':panitia,admin')->group(function () {

        Route::resource('tahapan', TahapanController::class)
            ->except('show');

        Route::resource('jadwal', JadwalController::class)
            ->except('show');

        Route::post('/pengumuman/{id}/pin', [PengumumanController::class, 'pin'])
            ->name('pengumuman.pin');

        Route::resource('pengumuman', PengumumanController::class)
            ->except('show');
    });


    // ---------- PERAN MAHASISWA BARU ----------
    // Informasi dan Progres

    Route::middleware(RoleMiddleware::class . ':mahasiswa')->group(function () {

        Route::get('/informasi', [InfoController::class, 'index'])
            ->name('info');

        Route::get('/progres', [ProgresController::class, 'index'])
            ->name('progres.index');

        Route::post('/progres', [ProgresController::class, 'store'])
            ->name('progres.store');

        Route::delete('/progres/{progres}', [ProgresController::class, 'destroy'])
            ->name('progres.destroy');
    });

});
