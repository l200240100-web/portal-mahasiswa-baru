<?php

namespace App\Http\Controllers;

use App\Models\{Lembaga, Pengumuman};

class PengumumanController extends CrudController   // Peran Panitia (Admin juga boleh)
{
    protected function model(): string { return Pengumuman::class; }
    protected function route(): string { return 'pengumuman'; }
    protected function title(): string { return 'Pengumuman'; }
    protected function with(): array { return ['lembaga']; }
    protected function order($q) { return $q->urut(); }
    protected function columns(): array
    {
        return ['judul' => 'Judul', 'tanggal' => 'Tanggal upload', 'lembaga.nama' => 'Sumber', 'link' => 'Link', 'penting' => 'Disematkan', 'terbit' => 'Terbit'];
    }
    protected function scope($q)
    {
        $u = auth()->user();
        return $u->role === 'panitia' ? $q->where('lembaga_id', $u->lembaga_id) : $q;
    }
    protected function defaults(): array { return ['tanggal' => now()->toDateString(), 'terbit' => true]; }
    protected function fields(): array
    {
        $f = [
            'judul' => ['Judul', 'text', 'required|max:200'],
            'isi' => ['Isi pengumuman', 'textarea', 'required'],
            'tanggal' => ['Tanggal upload', 'date', 'required|date'],
            'link' => ['Link terkait (opsional, diawali https://)', 'url', 'nullable|url:http,https|max:255'],
            'foto' => ['Foto (opsional, maks. 2 MB)', 'file', 'nullable|image|max:2048'],
            'lembaga_id' => ['Lembaga sumber', 'select', 'nullable|exists:lembagas,id', Lembaga::pluck('nama', 'id')->all()],
            'penting' => ['Sematkan (pin) di bagian atas', 'checkbox', 'boolean'],
            'terbit' => ['Terbitkan', 'checkbox', 'boolean'],
        ];
        if (auth()->user()->role === 'panitia') unset($f['lembaga_id']);
        return $f;
    }
    protected function prepare(array $d, $item = null): array
    {
        if (auth()->user()->role === 'panitia') $d['lembaga_id'] = auth()->user()->lembaga_id;
        return $d;
    }

    /** Sematkan / lepas sematan dengan satu klik dari tabel. */
    public function pin($id)
    {
        $p = $this->scope(Pengumuman::query())->findOrFail($id);
        $p->update(['penting' => ! $p->penting]);
        return back()->with('ok', $p->penting ? 'Pengumuman disematkan.' : 'Sematan dilepas.');
    }
}
