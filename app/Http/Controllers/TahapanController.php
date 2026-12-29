<?php

namespace App\Http\Controllers;

use App\Models\{Lembaga, Tahapan};

class TahapanController extends CrudController   // Peran Panitia (Admin juga boleh)
{
    protected function model(): string { return Tahapan::class; }
    protected function route(): string { return 'tahapan'; }
    protected function title(): string { return 'Tahapan Roadmap'; }
    protected function with(): array { return ['lembaga']; }
    protected function order($q) { return $q->orderBy('urutan'); }
    protected function columns(): array
    {
        return ['urutan' => '#', 'nama' => 'Tahapan', 'lembaga.nama' => 'Lembaga', 'tenggat' => 'Tenggat', 'wajib' => 'Wajib'];
    }
    protected function scope($q)
    {
        $u = auth()->user();
        return $u->role === 'panitia' ? $q->where('lembaga_id', $u->lembaga_id) : $q;
    }
    protected function defaults(): array { return ['urutan' => (Tahapan::max('urutan') ?? 0) + 1, 'wajib' => true]; }
    protected function fields(): array
    {
        $f = [
            'urutan' => ['Urutan', 'number', 'required|integer|min:1'],
            'nama' => ['Nama tahapan', 'text', 'required|max:150'],
            'lembaga_id' => ['Lembaga penyelenggara', 'select', 'required|exists:lembagas,id', Lembaga::pluck('nama', 'id')->all()],
            'tenggat' => ['Tenggat', 'date', 'nullable|date'],
            'deskripsi' => ['Deskripsi', 'textarea', 'nullable'],
            'wajib' => ['Wajib diikuti', 'checkbox', 'boolean'],
        ];
        if (auth()->user()->role === 'panitia') unset($f['lembaga_id']);   // otomatis lembaganya sendiri
        return $f;
    }
    protected function prepare(array $d, $item = null): array
    {
        if (auth()->user()->role === 'panitia') $d['lembaga_id'] = auth()->user()->lembaga_id;
        return $d;
    }
}
