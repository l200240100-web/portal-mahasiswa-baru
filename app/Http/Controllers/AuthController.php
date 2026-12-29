<?php

namespace App\Http\Controllers;

use App\Models\{Lembaga, PermintaanAkses, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Auth, Hash};
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin() { return view('auth.login'); }

    public function login(Request $r)
    {
        $cred = $r->validate(['email' => 'required|email', 'password' => 'required'], $this->pesan(), $this->atribut());

        if (Auth::attempt($cred, $r->boolean('remember'))) {
            $r->session()->regenerate();
            if (auth()->user()->role === 'admin') session(['popup_akses' => true]); // pop-up permintaan akses
            return redirect()->route('dashboard');
        }

        // Staf yang permintaannya belum disetujui Admin
        $q = PermintaanAkses::where('email', $cred['email'])->where('status', '!=', 'disetujui')->first();
        if ($q && Hash::check($cred['password'], $q->password)) {
            $msg = $q->status === 'ditolak'
                ? 'Permintaan akses Anda ditolak. Hubungi Admin.'
                : 'Permintaan akses Anda masih menunggu persetujuan Admin.';
            return back()->withErrors(['email' => $msg])->onlyInput('email');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    // ----- Pintu staf (logo di halaman masuk) -----
    public function showStaf()
    {
        return view('auth.akses-staff', ['lembagas' => Lembaga::orderBy('nama')->get()]);
    }

    public function requestStaf(Request $r)
    {
        $d = $r->validate([
            'nama' => 'required|string|max:100',
            'email' => ['required', 'email', 'unique:users,email', Rule::unique('permintaan_akses', 'email')->where('status', 'menunggu')],
            'password' => 'required|min:6',
            'role' => 'required|in:panitia,admin',
            'lembaga_id' => ['nullable', 'required_if:role,panitia', 'exists:lembagas,id'],
        ], $this->pesan(), $this->atribut());

        PermintaanAkses::create([
            'name' => $d['nama'], 'email' => $d['email'], 'password' => Hash::make($d['password']),
            'peran' => $d['role'], 'lembaga_id' => $d['role'] === 'panitia' ? ($d['lembaga_id'] ?? null) : null,
        ]);

        return redirect()->route('akses-staff.form')
            ->with('success', 'Permintaan terkirim. Setelah Admin menyetujui, masuk dengan email dan password tadi.');
    }

    // ----- Mahasiswa baru -----
    public function showRegister() { return view('auth.register'); }

    public function register(Request $r)
    {
        $d = $r->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6|confirmed',
        ], $this->pesan(), $this->atribut());

        $user = User::create($d + ['role' => 'mahasiswa']);
        Auth::login($user);
        return redirect()->route('dashboard');
    }

    public function logout(Request $r)
    {
        Auth::logout();
        $r->session()->invalidate();
        $r->session()->regenerateToken();
        return redirect()->route('login');
    }
}
