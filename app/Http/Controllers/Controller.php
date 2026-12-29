<?php

namespace App\Http\Controllers;

abstract class Controller
{
    /** Pesan validasi berbahasa Indonesia (proyek ini belum memakai berkas lang/id). */
    protected function pesan(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'required_if' => ':attribute wajib diisi.',
            'email' => 'Format :attribute tidak valid.',
            'unique' => ':attribute sudah digunakan.',
            'min' => ':attribute minimal :min karakter.',
            'max' => ':attribute terlalu panjang atau terlalu besar (maks. :max).',
            'in' => ':attribute tidak valid.',
            'exists' => ':attribute tidak ditemukan.',
            'confirmed' => 'Konfirmasi :attribute tidak cocok.',
            'integer' => ':attribute harus berupa angka bulat.',
            'date' => ':attribute bukan tanggal yang valid.',
            'url' => ':attribute harus berupa tautan yang diawali http:// atau https://.',
            'image' => ':attribute harus berupa gambar.',
        ];
    }

    protected function atribut(): array
    {
        return ['name' => 'Nama', 'nama' => 'Nama', 'email' => 'Email', 'password' => 'Password', 'role' => 'Peran',
            'lembaga_id' => 'Lembaga', 'tahapan_id' => 'Tahapan', 'judul' => 'Judul', 'isi' => 'Isi', 'tanggal' => 'Tanggal',
            'link' => 'Link', 'foto' => 'Foto', 'urutan' => 'Urutan', 'tenggat' => 'Tenggat', 'pertanyaan' => 'Pertanyaan',
            'jawaban' => 'Jawaban', 'kuota' => 'Kuota'];
    }
}
