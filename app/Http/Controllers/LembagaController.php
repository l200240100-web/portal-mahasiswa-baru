<?php

namespace App\Http\Controllers;

use App\Models\Lembaga;

class LembagaController extends CrudController   // Peran Admin
{
    protected function model(): string { return Lembaga::class; }
    protected function route(): string { return 'lembaga'; }
    protected function title(): string { return 'Lembaga / Biro'; }
    protected function columns(): array { return ['nama' => 'Nama', 'deskripsi' => 'Deskripsi', 'kontak' => 'Kontak']; }
    protected function fields(): array
    {
        return [
            'nama' => ['Nama', 'text', 'required|max:100'],
            'deskripsi' => ['Deskripsi', 'textarea', 'nullable'],
            'kontak' => ['Kontak', 'text', 'nullable|max:100'],
            'tautan' => ['Tautan resmi (website/Instagram/Telegram)', 'url', 'nullable|url:http,https|max:255'],
        ];
    }
}
