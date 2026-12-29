<?php

namespace App\Http\Controllers;

use App\Models\{Faq, Jadwal, Pengumuman};

class InfoController extends Controller   // Halaman baca untuk Mahasiswa Baru
{
    public function index()
    {
        $berita = Pengumuman::with('lembaga')->where('terbit', true)->urut()->get();
        return view('info.index', [
            'slider' => $berita->take(4),
            'utama' => $berita->where('penting', true),
            'terbaru' => $berita->where('penting', false),
            'jadwal' => Jadwal::with('tahapan.lembaga')->orderBy('tanggal')->get(),
            'faq' => Faq::orderBy('urutan')->get(),
        ]);
    }
}
