
@extends('layouts.app')

@section('title', 'Akses Staf | MABA-Hub')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    body {
        margin: 0;
        padding: 0;
        font-family: Arial, sans-serif;
    }

    .staff-page {
        width: 100%;
        min-height: 100vh;
        display: flex;
        background: linear-gradient(180deg, #D3DCF6, #F4F6FB);
    }

    /* PANEL KIRI */
    .staff-hero {
        width: 52%;
        min-height: 100vh;
        padding: 3rem 3.5rem;
        display: flex;
        flex-direction: column;
        justify-content: center;
        position: relative;
        overflow: hidden;
        color: white;
        background: linear-gradient(145deg, #1E3A8A, #2563EB);
    }

    .staff-hero::after {
        content: "";
        position: absolute;
        width: 20rem;
        height: 20rem;
        right: -5rem;
        bottom: -9rem;
        border-radius: 50%;
        background: rgba(255,255,255,.10);
    }

    .staff-brand {
        display: flex;
        align-items: center;
        gap: .75rem;
        width: fit-content;
        margin-bottom: 1.5rem;
        color: white;
        text-decoration: none;
        font-size: 1.6rem;
        font-weight: 700;
        position: relative;
        z-index: 2;
    }

    .staff-brand:hover {
        color: white;
        opacity: .85;
    }

    .staff-logo {
        width: 3rem;
        height: 3rem;
        display: grid;
        place-items: center;
        background: white;
        border-radius: .8rem;
    }

    .staff-hero h1 {
        max-width: 35rem;
        font-size: 2.25rem;
        line-height: 1.2;
        font-weight: 700;
        margin: 0 0 1rem;
    }

    .staff-description {
        max-width: 35rem;
        font-size: 1rem;
        line-height: 1.6;
        margin: 0;
    }

    .staff-roadmap {
        width: 100%;
        max-width: 29rem;
        margin-top: 3.5rem;
        position: relative;
        z-index: 1;
    }

    /* PANEL KANAN */
    .staff-right {
        width: 48%;
        min-height: 100vh;
        padding: 2rem;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(180deg, #D3DCF6, #F4F6FB);
    }

    /* FORM */
    .staff-card {
        width: 100%;
        max-width: 28.5rem;
        padding: 2rem;
        border-radius: 1rem;
        background: white;
        box-shadow: 0 8px 25px rgba(0,0,0,.08);
    }

    .staff-card h2 {
        margin: 0 0 .5rem;
        font-size: 1.65rem;
        font-weight: 700;
        color: #111827;
    }

    .staff-card .description {
        margin-bottom: 1rem;
        color: #475569;
        font-size: .9rem;
        line-height: 1.5;
    }

    .staff-form-group {
        margin-bottom: 1rem;
    }

    .staff-form-group label {
        display: block;
        margin-bottom: .5rem;
        font-size: .9rem;
        font-weight: 600;
        color: #111827;
    }

    .staff-form-group input,
    .staff-form-group select {
        width: 100%;
        height: 44px;
        padding: .6rem .75rem;
        border: 1px solid #94A3B8;
        border-radius: .5rem;
        background: white;
        color: #111827;
        font-size: .95rem;
    }

    .staff-form-group input:focus,
    .staff-form-group select:focus {
        outline: none;
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37,99,235,.12);
    }

    .staff-submit {
        width: 100%;
        padding: .8rem;
        border: none;
        border-radius: .5rem;
        background: linear-gradient(90deg, #1E40AF, #2563EB);
        color: white;
        font-size: .95rem;
        font-weight: 700;
        cursor: pointer;
    }

    .staff-submit:hover {
        background: #1E40AF;
    }

    .staff-back {
        display: inline-block;
        margin-top: 1rem;
        color: #1D4ED8;
        font-size: .9rem;
        font-weight: 600;
    }

    .staff-alert {
        padding: .75rem;
        margin-bottom: 1rem;
        border-radius: .5rem;
        font-size: .9rem;
    }

    .staff-alert-error {
        color: #991B1B;
        background: #FEE2E2;
    }

    .staff-alert-success {
        color: #166534;
        background: #DCFCE7;
    }

    /* RESPONSIVE */
    @media(max-width: 991px) {
        .staff-page {
            flex-direction: column;
        }

        .staff-hero {
            width: 100%;
            min-height: auto;
            padding: 3rem 2rem;
        }

        .staff-hero h1 {
            font-size: 1.8rem;
        }

        .staff-roadmap {
            max-width: 25rem;
            margin-top: 2rem;
        }

        .staff-right {
            width: 100%;
            min-height: auto;
            padding: 2.5rem 1rem;
        }

        .staff-card {
            max-width: 32rem;
        }
    }

    @media(max-width: 480px) {
        .staff-hero {
            padding: 2rem 1.5rem;
        }

        .staff-hero h1 {
            font-size: 1.6rem;
        }

        .staff-brand {
            font-size: 1.35rem;
        }

        .staff-card {
            padding: 1.5rem;
        }
    }
</style>

<div class="staff-page">

    <!-- BAGIAN KIRI -->
    <section class="staff-hero">

        <a href="{{ route('login') }}" class="staff-brand">
            <span class="staff-logo">
                <svg width="34" height="34" viewBox="0 0 34 34">
                    <path d="M17 6 2 13l15 7 15-7z"
                          fill="#1D4ED8"/>
                    <path d="M8 18v6c5 5 13 5 18 0v-6l-9 4z"
                          fill="#60A5FA"/>
                    <path d="M30 14v10"
                          stroke="#F59E0B"
                          stroke-width="2.5"/>
                </svg>
            </span>
            <span>MABA-Hub</span>
        </a>

        <h1>Satu tempat untuk semua tahapan pasca-PMB</h1>

        <p class="staff-description">
            TOEFL, TBA, verifikasi berkas, hingga orientasi
            kampus tersusun runtut dalam satu dasbor.
        </p>

        <svg class="staff-roadmap"
             viewBox="0 0 460 190"
             role="img"
             aria-label="Alur Berkas, TOEFL, TBA, Orientasi">

            <path d="M42 135 157 77 283 88 398 20"
                  fill="none"
                  stroke="#fff"
                  stroke-opacity=".55"
                  stroke-width="5"
                  stroke-linecap="round"
                  stroke-dasharray="0 13"/>

            <g fill="#fff">
                <circle cx="42" cy="135" r="18"/>
                <circle cx="157" cy="77" r="18"/>
                <circle cx="283" cy="88" r="18"/>
                <circle cx="398" cy="20" r="18"/>
            </g>

            <g text-anchor="middle" font-weight="700">
                <g fill="#1D4ED8" font-size="16">
                    <text x="42" y="141">1</text>
                    <text x="157" y="83">2</text>
                    <text x="283" y="94">3</text>
                    <text x="398" y="26">4</text>
                </g>

                <g fill="#fff" font-size="14">
                    <text x="42" y="174">Berkas</text>
                    <text x="157" y="116">TOEFL</text>
                    <text x="283" y="127">TBA</text>
                    <text x="398" y="59">Orientasi</text>
                </g>
            </g>
        </svg>

    </section>

    <!-- BAGIAN KANAN -->
    <section class="staff-right">

        <div class="staff-card">

            <h2>Akses Staf</h2>

            <p class="description">
                Ajukan akses sebagai Panitia atau Admin.
                Admin akan menyetujui dan menentukan peran Anda.
                Sudah disetujui? Masuk lewat halaman masuk biasa.
            </p>

            @if ($errors->any())
                <div class="staff-alert staff-alert-error">
                    {{ $errors->first() }}
                </div>
            @endif

            @if (session('success'))
                <div class="staff-alert staff-alert-success">
                    {{ session('success') }}
                </div>
            @endif

            <form method="POST" action="{{ url('/akses-staff') }}">
                @csrf

                <div class="staff-form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                    >
                </div>

                <div class="staff-form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="staff-form-group">
                    <label for="password">
                        Password (min. 6 karakter)
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="6"
                        required
                    >
                </div>

                <div class="staff-form-group">
                    <label for="role">Peran yang diajukan</label>
                    <select name="role" id="role" class="form-select" required>
                        <option value="">-- Pilih Peran --</option>
                        <option value="panitia" @selected(old('role') === 'panitia')>Panitia</option>
                        <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                    </select>
                </div>

                <div class="staff-form-group">
                    <label for="lembaga_id">
                        Lembaga (untuk Panitia)
                    </label>

                    <select name="lembaga_id" id="lembaga_id" class="form-select">
                        <option value="">--Pilih Lembaga--</option>
                        @foreach (($lembagas ?? []) as $l)
                            <option value="{{ $l->id }}" @selected(old('lembaga_id') == $l->id)>{{ $l->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="staff-submit">
                    Kirim permintaan
                </button>

            </form>

            <a href="{{ route('login') }}" class="staff-back">
                Kembali ke halaman masuk
            </a>

        </div>

    </section>

</div>

@endsection
