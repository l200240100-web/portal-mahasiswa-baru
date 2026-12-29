<?php

namespace App\Http\Controllers;

use App\Models\{Progres, Tahapan};
use Illuminate\Http\Request;

class ProgresController extends Controller   // Peran Mahasiswa Baru
{
    public function index()
    {
        return view('progres.index', [
            'tahapans' => Tahapan::with('lembaga')->orderBy('urutan')->get(),
            'progres' => Progres::where('user_id', auth()->id())->get()->keyBy('tahapan_id'),
        ]);
    }

    // Simpan atau ubah status satu tahapan milik mahasiswa yang login
    public function store(Request $r)
    {
        $d = $r->validate([
            'tahapan_id' => 'required|exists:tahapans,id',
            'status' => 'required|in:belum,terjadwal,selesai',
            'catatan' => 'nullable|max:255',
        ], $this->pesan(), $this->atribut());

        Progres::updateOrCreate(['user_id' => auth()->id(), 'tahapan_id' => $d['tahapan_id']], $d);
        return back()->with('ok', 'Progres disimpan.');
    }

    // Reset progres satu tahapan
    public function destroy(Progres $progres)
    {
        abort_if($progres->user_id !== auth()->id(), 403);
        $progres->delete();
        return back()->with('ok', 'Progres direset.');
    }
}
