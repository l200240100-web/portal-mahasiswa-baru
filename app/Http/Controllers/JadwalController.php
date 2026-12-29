<?php

namespace App\Http\Controllers;

use App\Models\{Jadwal, Tahapan};

class JadwalController extends CrudController   // Peran Panitia (Admin juga boleh)
{
    protected function model(): string { return Jadwal::class; }
    protected function route(): string { return 'jadwal'; }
    protected function title(): string { return 'Jadwal Pelaksanaan'; }
    protected function with(): array { return ['tahapan']; }
    protected function order($q) { return $q->orderBy('tanggal'); }
    protected function columns(): array
    {
        return ['tahapan.nama' => 'Tahapan', 'gelombang' => 'Gelombang', 'tanggal' => 'Tanggal', 'waktu' => 'Waktu', 'lokasi' => 'Lokasi', 'kuota' => 'Kuota'];
    }
    protected function scope($q)
    {
        $u = auth()->user();
        return $u->role === 'panitia' ? $q->whereHas('tahapan', fn ($t) => $t->where('lembaga_id', $u->lembaga_id)) : $q;
    }
    protected function fields(): array
    {
        $u = auth()->user();
        $tahapan = Tahapan::when($u->role === 'panitia', fn ($q) => $q->where('lembaga_id', $u->lembaga_id))->orderBy('urutan')->pluck('nama', 'id')->all();
        return [
            'tahapan_id' => ['Tahapan', 'select', 'required|exists:tahapans,id', $tahapan],
            'gelombang' => ['Gelombang', 'text', 'nullable|max:50'],
            'tanggal' => ['Tanggal', 'date', 'required|date'],
            'waktu' => ['Waktu (mis. 08.00-10.00)', 'text', 'nullable|max:50'],
            'lokasi' => ['Lokasi / link', 'text', 'nullable|max:255'],
            'kuota' => ['Kuota', 'number', 'nullable|integer|min:1'],
        ];
    }
}
