<?php

namespace App\Http\Controllers;

use App\Models\{Lembaga, PermintaanAkses, User};
use Illuminate\Http\Request;

class AksesController extends Controller   // Peran Admin: verifikasi permintaan akses staf
{
    public function index()
    {
        return view('akses.index', [
            'menunggu' => PermintaanAkses::with('lembaga')->where('status', 'menunggu')->latest()->get(),
            'riwayat' => PermintaanAkses::where('status', '!=', 'menunggu')->latest()->get(),
            'lembagas' => Lembaga::orderBy('nama')->get(),
        ]);
    }

    public function setujui(Request $r, PermintaanAkses $permintaan)
    {
        abort_unless($permintaan->status === 'menunggu', 404);
        $d = $r->validate([
            'peran' => 'required|in:panitia,admin',
            'lembaga_id' => ['nullable', 'required_if:peran,panitia', 'exists:lembagas,id'],
        ], $this->pesan(), $this->atribut() + ['peran' => 'Peran']);

        User::create([
            'name' => $permintaan->name, 'email' => $permintaan->email, 'password' => $permintaan->password,
            'role' => $d['peran'], 'lembaga_id' => $d['peran'] === 'panitia' ? $d['lembaga_id'] : null,
        ]);
        $permintaan->update(['status' => 'disetujui']);
        return back()->with('ok', 'Akses disetujui. ' . $permintaan->name . ' sekarang bisa masuk.');
    }

    public function tolak(PermintaanAkses $permintaan)
    {
        abort_unless($permintaan->status === 'menunggu', 404);
        $permintaan->update(['status' => 'ditolak']);
        return back()->with('ok', 'Permintaan ditolak.');
    }
}
