# portal-mahasiswa-baru
Website Portal Informasi Mahasiswa Baru
Mata Kuliah: Pemrograman Web Framework (Laravel)
Kelompok: 12 
Nama Anggota: 1. Fadella Dhewi Puspasari [L200240074]
              2. Qonita Azizah [L200240100]
              3. Dewi Handayani [L200240150]
Program Studi / Kelas: Teknik Informatika / B
Dosen Pengampu: Widi Widayat. S.Kom., M.Eng.

---

## 1. Deskripsi Project

### 1.1 Judul

**MABA-Hub: Web Portal Informasi Terintegrasi (One-Stop Information Center) untuk Mahasiswa Baru Pasca-PMB**

### 1.2 Identitas Anggota Kelompok

| No | Nama Lengkap            | NIM        | Peran Utama                                                       | Akun GitHub        |
|----|-------------------------|------------|-------------------------------------------------------------------|--------------------|
| 1  | Qonita Azizah           | L200240100 | Ketua Kelompok, pemegang peran **Admin**                          | l200240100-web     |
| 2  | Dewi Handayani          | L200240150 | Database Designer, pemegang peran **Panitia** (pengelola lembaga) | Dewi Handayani     |
| 3  | Fadella Dhewi Puspasari | L200240074 | UI Developer, QA, pemegang peran **Mahasiswa Baru**               | l200240074-spec    |

### 1.3 Latar Belakang Masalah

Mahasiswa baru (maba) sering mengalami kebingungan dan ketinggalan informasi penting mengenai alur kewajiban pasca-dinyatakan lolos PMB (Penerimaan Mahasiswa Baru), seperti pelaksanaan tes TOEFL dan Tes Baca Tulis Al-Qur'an (TBA). Hal ini terjadi karena pengumuman dan pelaksanaan kegiatan tersebar di berbagai platform yang terpisah, seperti situs web lembaga yang berbeda, Instagram, hingga grup Telegram, tanpa adanya satu pusat informasi yang terintegrasi.

Akibatnya, maba kesulitan melacak tahapan yang harus diselesaikan dan berisiko melewatkan agenda wajib kampus.

### 1.4 Deskripsi Aplikasi

MABA-Hub adalah platform web portal informasi terintegrasi (one-stop information center) khusus untuk mahasiswa baru pasca-PMB, dibangun dengan framework Laravel. Web ini menyatukan seluruh roadmap atau alur kegiatan dari berbagai biro dan lembaga kampus, seperti penjadwalan tes TOEFL, TBA, verifikasi berkas, hingga orientasi kampus, ke dalam satu dasbor yang runtut.

Dengan MABA-Hub, mahasiswa baru tidak perlu lagi mencari informasi di berbagai aplikasi atau media sosial yang berbeda. Mereka cukup membuka dasbor untuk melihat tahapan apa saja yang wajib diselesaikan, kapan jadwalnya, siapa lembaga penyelenggaranya, dan sejauh mana progres mereka. Perwakilan biro/lembaga mengelola informasi tahapan, jadwal, dan pengumuman masing-masing melalui panel pengelola.

### 1.5 Tujuan

**Tujuan umum:** menyediakan satu pusat informasi terpadu yang membantu mahasiswa baru memahami dan menyelesaikan seluruh kewajiban pasca-PMB tepat waktu.

**Tujuan khusus:**

1. Menyatukan roadmap kegiatan wajib dari berbagai biro dan lembaga dalam satu dasbor yang berurutan.
2. Menyediakan jadwal pelaksanaan (TOEFL, TBA, verifikasi berkas, orientasi, dan lainnya) yang mudah dilihat dan selalu diperbarui.
3. Membantu mahasiswa baru melacak tahapan yang sudah dan belum diselesaikan agar tidak melewatkan agenda wajib.
4. Menyediakan pengumuman terpusat dengan sumber lembaga yang jelas, menggantikan informasi yang tersebar di Instagram, Telegram, dan situs lembaga.
5. Mengurangi pertanyaan berulang kepada panitia melalui FAQ.
6. Menerapkan konsep MVC, autentikasi, otorisasi berbasis peran, relasi database, dan CRUD pada Laravel.

### 1.6 Aktor Sistem

Aplikasi memiliki 3 aktor. Setiap anggota kelompok memegang satu peran, lengkap dengan modul CRUD dan halamannya sendiri.

| Aktor          | Deskripsi                                          | Hak Akses Utama                                               | Dikerjakan oleh |
|----------------|----------------------------------------------------|---------------------------------------------------------------|-----------------|
| Admin          | Pengelola utama sistem                             | Mengelola pengguna, lembaga/biro, dan FAQ                     | Qonita Azizah   |
| Panitia        | Perwakilan biro/lembaga (mis. penyelenggara TOEFL, | Mengelola tahapan roadmap, jadwal pelaksanaan, dan pengumuman | Dewi Handayani  |
|                | TBA, verifikasi berkas, orientasi)                 |                                                               |                 |
| Mahasiswa Baru | Pengguna utama portal                              | Mengelola profil dan progres tahapannya,                      | Fadella Dhewi P |
|                |                                                    | serta melihat roadmap, jadwal, pengumuman, dan FAQ            |                 |
### 1.7 Fitur Utama

1. **Autentikasi dan Manajemen Pengguna**: registrasi/login, reset password, dan pembagian peran (Admin, Panitia, Mahasiswa Baru).
2. **Dasbor Roadmap Mahasiswa Baru**: alur tahapan pasca-PMB yang berurutan (misalnya TOEFL, TBA, verifikasi berkas, orientasi), lengkap dengan status dan tenggat tiap tahapan.
3. **Manajemen Tahapan Roadmap**: panitia/admin menyusun tahapan, urutan, penyelenggara, deskripsi, dan status wajib atau opsional.
4. **Jadwal Pelaksanaan Kegiatan**: jadwal per tahapan (gelombang, tanggal, waktu, lokasi/link, kuota) dalam tampilan daftar dan kalender.
5. **Pelacak Progres Tahapan**: mahasiswa menandai status tiap tahapan (belum, terjadwal, selesai) dan melihat persentase progres keseluruhan.
6. **Pengumuman Terpusat**: pengumuman dari berbagai lembaga dalam satu tempat, dengan label sumber lembaga dan penanda pengumuman penting.
7. **Direktori Lembaga/Biro**: profil singkat, kontak, dan tautan resmi (website, Instagram, Telegram) tiap lembaga penyelenggara.
8. **FAQ dan Pencarian**: pertanyaan umum per kategori dengan pencarian kata kunci.
9. **Pengingat Tenggat di Dasbor**: sorotan tahapan yang mendekati tenggat atau belum diselesaikan.

### 1.8 Teknologi

| Komponen          | Teknologi                                                                        |
|-------------------|----------------------------------------------------------------------------------|
| Framework backend | Laravel (versi stabil terbaru yang kompatibel dengan PHP di lingkungan kelompok) |
| Bahasa            | PHP                                                                              |
| Database          | MySQL / MariaDB                                                                  |
| Frontend          | Blade Template, Bootstrap atau Tailwind CSS                                      |
| Autentikasi       | Laravel Breeze / Laravel UI                                                      |
| Version control   | Git (GitHub / GitLab)                                                            |
| Tools pendukung   | Composer, NPM, Postman, draw.io (ERD), Figma (wireframe)                         |

---

## 2. Task Breakdown

### 2.1 Pembagian Peran dan Modul CRUD

Pembagian dilakukan **per peran (role)**. Setiap anggota memegang satu peran dan bertanggung jawab penuh atas modul CRUD milik peran tersebut (migration, model, controller, request validation, view Blade, route, dan seeder), termasuk dashboard dan hak akses perannya.

| Anggota        | Peran yang Dipegang | Modul CRUD                                      | Operasi                      |
|----------------|---------------------|-------------------------------------------------|------------------------------|
| Qonita Azizah  | **Admin**           | Pengguna (Users & Roles), Lembaga/Biro, FAQ     | Create, Read, Update, Delete |
| Dewi Handayani | **Panitia**         | Tahapan Roadmap, Jadwal Pelaksanaan, Pengumuman | Create, Read, Update, Delete |
| Fadella Dhewi P| **Mahasiswa Baru**  | Profil Mahasiswa, Progres Tahapan               | Create, Read, Update, Delete |

### 2.2 Rincian Tugas per Anggota

#### Anggota 1: Qonita (Ketua Kelompok, Peran Admin)

- Menyiapkan proyek awal Laravel, `.env.example`, dan repository.
- Mengatur autentikasi dan middleware peran (Admin, Panitia, Mahasiswa Baru).
- **CRUD Pengguna:** kelola akun, ubah peran, aktif/nonaktif akun, serta hubungan akun Panitia dengan lembaganya.
- **CRUD Lembaga/Biro:** nama lembaga, deskripsi, kontak, tautan resmi (website, Instagram, Telegram).
- **CRUD FAQ:** pertanyaan, jawaban, kategori, urutan tampil.
- Dashboard Admin (ringkasan jumlah pengguna, lembaga, dan tahapan).
- Mengoordinasikan merge, code review, jadwal pengerjaan, serta menyusun README.

#### Anggota 2: Dewi (Database Designer, Peran Panitia)

- Merancang ERD dan struktur database keseluruhan.
- **CRUD Tahapan Roadmap:** nama tahapan, urutan, lembaga penyelenggara, deskripsi, wajib/opsional, tenggat.
- **CRUD Jadwal Pelaksanaan:** tahapan terkait, gelombang, tanggal, waktu, lokasi/link, kuota, keterangan.
- **CRUD Pengumuman:** judul, isi, lampiran, lembaga sumber, tanggal terbit, penanda penting, status (draf/terbit).
- Pembatasan akses: Panitia hanya dapat mengelola data milik lembaganya.
- Dashboard Panitia dan seeder data dummy (tahapan TOEFL, TBA, verifikasi berkas, orientasi).

#### Anggota 3: Fadella (UI Developer, QA, Peran Mahasiswa Baru)

- Merancang wireframe dan layout dasar responsif untuk seluruh peran.
- **CRUD Profil Mahasiswa:** data diri maba (nama, nomor PMB, program studi, jalur masuk, kontak).
- **CRUD Progres Tahapan:** status tiap tahapan per mahasiswa (belum, terjadwal, selesai), catatan, dan perhitungan persentase progres.
- Dasbor roadmap mahasiswa: alur tahapan berurutan, jadwal (daftar/kalender), pengumuman terbaru, FAQ dan pencarian, serta pengingat tenggat.
- Pengujian fungsional seluruh modul dan pelaporan bug.

> Ketergantungan antar peran: Progres Tahapan (Anggota 3) dan Jadwal Pelaksanaan (Anggota 2) bergantung pada data Tahapan Roadmap, sedangkan seluruh peran bergantung pada autentikasi dari Anggota 1. Karena itu Tahapan Roadmap dan autentikasi dikerjakan lebih dulu, lalu modul lain mengikuti.

### 2.3 Tugas Bersama

| Tugas                                                 | Penanggung Jawab                           |
|-------------------------------------------------------|--------------------------------------------|
| Analisis kebutuhan dan penyusunan user story          | Seluruh anggota                            |
| Perancangan ERD                                       | Dewi (dengan masukan seluruh anggota)      |
| Perancangan wireframe/UI                              | fadella (dengan masukan seluruh anggota)   |
| Pengujian dan perbaikan bug                           | Seluruh anggota, dikoordinasikan Fadella   |
| Penulisan laporan dan README                          | Seluruh anggota, dikoordinasikan Qonita    |
| Presentasi dan demo aplikasi                          | Seluruh anggota                            |

### 2.4 Rencana Jadwal Pengerjaan

| Tahap | Kegiatan                                                        | Perkiraan Waktu |
|-------|-----------------------------------------------------------------|-----------------|
| 1     | Analisis kebutuhan, ERD, wireframe, setup repository            | Minggu 1        |
| 2     | Autentikasi, layout dasar, dan modul CRUD tahap awal            | Minggu 2-3      |
| 3     | Pengembangan modul CRUD masing-masing anggota                   | Minggu 3-5      |
| 4     | Integrasi modul, dasbor roadmap, progres, dan pengingat tenggat | Minggu 6        |
| 5     | Pengujian, perbaikan bug, dan penyempurnaan UI                  | Minggu 7        |
| 6     | Dokumentasi, finalisasi, dan presentasi                         | Minggu 8        |

### 2.5 Aturan Kolaborasi Git

1. Branch `main` hanya berisi kode stabil; pengembangan dilakukan di branch `develop`.
2. Setiap anggota bekerja di branch fitur dengan format `feature/nama-modul-nama-anggota`, sesuai peran masing-masing, yaitu `feature/admin-qonita`, `feature/panitia-dewi`, dan `feature/mahasiswa-fadella`.
3. Perubahan digabungkan ke `develop` melalui Pull Request/Merge Request dan ditinjau minimal oleh satu anggota lain.
4. Pesan commit jelas dan konsisten, misalnya `feat: tambah CRUD tahapan roadmap` atau `fix: perbaiki validasi jadwal`.
5. Setiap anggota wajib memiliki commit pada repository sebagai bukti kontribusi.

---

## 3. Project Repository

| Item                | Keterangan                                                         |
|---------------------|--------------------------------------------------------------------|
| Platform            | GitHub                                                             |
| Nama repository     | `portal-mahasiswa-baru`                                            |
| Link repository     | **https://github.com/l200240100-web/portal-mahasiswa-baru**        |
| Visibilitas         | Public (dapat diakses seluruh anggota kelompok dan dosen pengampu) |
| Branch utama        | `main`                                                             |
| Branch pengembangan | `develop`                                                          |

### 3.1 Akses Repository

Akun pemilik repository: `l200240100-web`. Anggota kelompok dan dosen ditambahkan sebagai collaborator agar dapat melakukan push atau meninjau kode.

| Pihak                | Akun            | Status Akses           |
|----------------------|-----------------|------------------------|
| Qonita (Anggota 1)   | l200240100-web  | Owner/Maintainer       |
| Dewi (Anggota 2)     | Dewi Handayani  | Collaborator/Developer |
| Fadella (Anggota 3)  | l200240074-spec | Collaborator/Developer |
| Dosen pengampu       | [username]      | Collaborator/Reporter  |

### 3.2 Branch Kerja

| Branch                       | Pemegang        | Keterangan                                  |
|------------------------------|-----------------|---------------------------------------------|
| `main`                       | Seluruh anggota | Branch utama, hanya berisi kode stabil      |
| `develop`                    | Seluruh anggota | Branch integrasi sebelum digabung ke `main` |
| `feature/admin-qonita`       | Qonita          | Peran Admin                                 |
| `feature/panitia-dewi`       | Dewi            | Peran Panitia                               |
| `feature/mahasiswa-fadella`  | Fadella         | Peran Mahasiswa Baru                        |

### 3.3 Isi Repository Awal

- Instalasi Laravel dasar (hasil `composer create-project laravel/laravel maba-hub`).
- `.env.example` dengan konfigurasi database contoh (file `.env` tidak di-commit).
- `.gitignore` bawaan Laravel.
- `README.md` berisi deskripsi project dan langkah instalasi.

### 3.4 Langkah Setup Lokal

```bash
git clone https://github.com/l200240100-web/portal-mahasiswa-baru.git
cd portal-mahasiswa-baru
composer install
cp .env.example .env
php artisan key:generate
# sesuaikan konfigurasi database di file .env
php artisan migrate --seed
npm install && npm run dev
php artisan serve
```

### 3.5 Checklist Kesiapan Repository

- [✅] Repository sudah dibuat di GitHub
- [✅] Repository sudah berisi proyek awal Laravel
- [✅] Seluruh anggota kelompok sudah menjadi collaborator
- [❌] Dosen pengampu sudah diberi akses
- [✅] Branch kerja per anggota sudah tersedia
- [✅] Branch `develop` sudah tersedia
- [✅] README berisi deskripsi project dan langkah instalasi
- [✅] Link repository sudah dicantumkan pada dokumen ini
