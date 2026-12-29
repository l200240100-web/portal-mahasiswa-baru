<?php

namespace App\Http\Controllers;

use App\Models\{Lembaga, User};

class PenggunaController extends CrudController   // Peran Admin
{
    protected function model(): string { return User::class; }
    protected function route(): string { return 'pengguna'; }
    protected function title(): string { return 'Pengguna'; }
    protected function with(): array { return ['lembaga']; }
    protected function columns(): array
    {
        return ['name' => 'Nama', 'email' => 'Email', 'role' => 'Peran', 'lembaga.nama' => 'Lembaga'];
    }
    protected function fields(): array
    {
        $id = request()->route('pengguna');
        return [
            'name' => ['Nama', 'text', 'required|max:100'],
            'email' => ['Email', 'email', 'required|email|unique:users,email,' . $id],
            'password' => ['Password' . ($id ? ' (kosongkan jika tidak diubah)' : ''), 'password', ($id ? 'nullable' : 'required') . '|min:6'],
            'role' => ['Peran', 'select', 'required|in:admin,panitia,mahasiswa', ['admin' => 'Admin', 'panitia' => 'Panitia', 'mahasiswa' => 'Mahasiswa Baru']],
            'lembaga_id' => ['Lembaga (khusus Panitia)', 'select', 'nullable|exists:lembagas,id', Lembaga::pluck('nama', 'id')->all()],
        ];
    }
    protected function prepare(array $d, $item = null): array
    {
        if (empty($d['password'])) unset($d['password']);
        if (($d['role'] ?? '') !== 'panitia') $d['lembaga_id'] = null;
        return $d;
    }
    public function destroy($id)
    {
        abort_if((int) $id === auth()->id(), 403, 'Akun yang sedang dipakai tidak bisa dihapus.');
        return parent::destroy($id);
    }
}
