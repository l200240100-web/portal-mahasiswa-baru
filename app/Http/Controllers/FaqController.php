<?php

namespace App\Http\Controllers;

use App\Models\Faq;

class FaqController extends CrudController   // Peran Admin
{
    protected function model(): string { return Faq::class; }
    protected function route(): string { return 'faq'; }
    protected function title(): string { return 'FAQ'; }
    protected function order($q) { return $q->orderBy('urutan'); }
    protected function columns(): array { return ['urutan' => '#', 'pertanyaan' => 'Pertanyaan', 'kategori' => 'Kategori']; }
    protected function defaults(): array { return ['urutan' => (Faq::max('urutan') ?? 0) + 1]; }
    protected function fields(): array
    {
        return [
            'urutan' => ['Urutan tampil', 'number', 'required|integer|min:1'],
            'pertanyaan' => ['Pertanyaan', 'text', 'required|max:255'],
            'jawaban' => ['Jawaban', 'textarea', 'required'],
            'kategori' => ['Kategori', 'text', 'nullable|max:100'],
        ];
    }
}
