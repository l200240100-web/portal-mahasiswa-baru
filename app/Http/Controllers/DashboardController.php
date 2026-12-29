<?php

namespace App\Http\Controllers;

use App\Models\{Jadwal, Lembaga, Pengumuman, Progres, Tahapan, User};

class DashboardController extends Controller
{
    public function index()
    {
        $u = auth()->user();

        if ($u->role === 'mahasiswa') {
            $tahapans = Tahapan::with('lembaga')->orderBy('urutan')->get();
            $progres = Progres::where('user_id', $u->id)->pluck('status', 'tahapan_id');
            $selesai = $progres->filter(fn ($s) => $s === 'selesai')->count();
            $berita = Pengumuman::with('lembaga')->where('terbit', true)->urut()->limit(4)->get();
            return view('dashboard', [
                'user' => $u, 'tahapans' => $tahapans, 'progres' => $progres, 'selesai' => $selesai,
                'total' => $tahapans->count(), 'persen' => $tahapans->count() ? round($selesai / $tahapans->count() * 100) : 0,
                'slider' => $berita, 'berita' => $berita->take(3),
            ]);
        }

        // Admin: semua data. Panitia: hanya data lembaganya.
        $lid = $u->role === 'panitia' ? $u->lembaga_id : null;
        $tahapan = Tahapan::when($lid, fn ($q) => $q->where('lembaga_id', $lid));
        $jadwal = Jadwal::when($lid, fn ($q) => $q->whereHas('tahapan', fn ($t) => $t->where('lembaga_id', $lid)));
        $pengumuman = Pengumuman::when($lid, fn ($q) => $q->where('lembaga_id', $lid));

        return view('dashboard', [
            'user' => $u, 'jmlUser' => User::count(), 'jmlLembaga' => Lembaga::count(),
            'jmlTahapan' => $tahapan->count(), 'jmlJadwal' => $jadwal->count(), 'jmlPengumuman' => $pengumuman->count(),
        ]);
    }
}
