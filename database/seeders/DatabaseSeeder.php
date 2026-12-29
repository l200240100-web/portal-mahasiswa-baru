<?php

namespace Database\Seeders;

use App\Models\{Faq, Jadwal, Lembaga, Pengumuman, Tahapan, User};
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $bahasa = Lembaga::create(['nama' => 'Pusat Bahasa', 'deskripsi' => 'Penyelenggara tes TOEFL', 'kontak' => 'bahasa@kampus.ac.id']);
        $quran = Lembaga::create(['nama' => 'Lembaga Al-Islam', 'deskripsi' => "Penyelenggara Tes Baca Tulis Al-Qur'an (TBA)"]);
        $akad = Lembaga::create(['nama' => 'Biro Akademik', 'deskripsi' => 'Verifikasi berkas dan orientasi']);

        User::create(['name' => 'Admin', 'email' => 'admin@maba.test', 'password' => 'password', 'role' => 'admin']);
        User::create(['name' => 'Panitia Bahasa', 'email' => 'panitia@maba.test', 'password' => 'password', 'role' => 'panitia', 'lembaga_id' => $bahasa->id]);
        User::create(['name' => 'Maba Contoh', 'email' => 'maba@maba.test', 'password' => 'password', 'role' => 'mahasiswa']);

        $tahapan = [];
        foreach ([
            [1, 'Verifikasi Berkas', $akad, '+7 days'], [2, 'Tes TOEFL', $bahasa, '+14 days'],
            [3, "Tes Baca Tulis Al-Qur'an (TBA)", $quran, '+21 days'], [4, 'Orientasi Kampus', $akad, '+30 days'],
        ] as [$u, $n, $l, $d]) {
            $tahapan[$u] = Tahapan::create(['urutan' => $u, 'nama' => $n, 'lembaga_id' => $l->id, 'wajib' => true, 'tenggat' => now()->modify($d)]);
        }

        Faq::create(['pertanyaan' => 'Apakah TOEFL wajib diikuti?', 'jawaban' => 'Ya, seluruh mahasiswa baru wajib mengikuti tes TOEFL sesuai jadwal.', 'kategori' => 'TOEFL', 'urutan' => 1]);
        Faq::create(['pertanyaan' => 'Apa itu TBA?', 'jawaban' => "Tes Baca Tulis Al-Qur'an yang wajib diikuti mahasiswa baru.", 'kategori' => 'TBA', 'urutan' => 2]);

        Pengumuman::create(['judul' => 'Jadwal TOEFL Gelombang 1 dibuka', 'isi' => 'Silakan cek jadwal pada menu Informasi.', 'lembaga_id' => $bahasa->id, 'penting' => true, 'terbit' => true, 'tanggal' => now()]);
        Pengumuman::create(['judul' => 'Pendaftaran TBA dimulai', 'isi' => "Peserta wajib membawa Al-Qur'an dan kartu identitas.", 'lembaga_id' => $quran->id, 'penting' => false, 'terbit' => true, 'tanggal' => now()->subDay()]);
        Pengumuman::create(['judul' => 'Panduan verifikasi berkas', 'isi' => 'Unggah berkas asli dan salinan sesuai daftar yang tersedia di Biro Akademik.', 'lembaga_id' => $akad->id, 'penting' => false, 'terbit' => true, 'tanggal' => now()->subDays(2)]);

        Jadwal::create(['tahapan_id' => $tahapan[2]->id, 'gelombang' => 'Gelombang 1', 'tanggal' => now()->modify('+14 days'), 'waktu' => '08.00-10.00', 'lokasi' => 'Lab Bahasa', 'kuota' => 100]);
    }
}
