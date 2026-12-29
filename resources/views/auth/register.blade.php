
@extends('layouts.app')

@section('title', 'Daftar | MABA-Hub')

@section('content')

<style>
    * {
        box-sizing: border-box;
    }

    html, body {
        margin: 0 !important;
        padding: 0 !important;
        width: 100%;
        min-height: 100%;
        font-family: Arial, Helvetica, sans-serif;
    }

    body {
        overflow: hidden;
    }

    /* HALAMAN UTAMA */
    .register-page {
        position: fixed;
        inset: 0;
        width: 100%;
        height: 100vh;
        display: grid;
        grid-template-columns: 52% 48%;
        overflow: hidden;
    }

    /* PANEL KIRI */
    .hero {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 50px 32px;
        overflow: hidden;
        color: #ffffff;
        background: linear-gradient(135deg, #19469F 0%, #2563EB 100%);
    }

    .hero::after {
        content: "";
        position: absolute;
        width: 180px;
        height: 180px;
        right: -40px;
        bottom: -90px;
        border-radius: 50%;
        background: rgba(255,255,255,.06);
    }

    .hero-content {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 600px;
    }

    /* LOGO */
    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        width: fit-content;
        margin-bottom: 24px;
        color: #ffffff;
        text-decoration: none;
        font-size: 1.6rem;
        font-weight: 700;
    }

    .brand:hover {
        color: #ffffff;
        opacity: .9;
    }

    .logo {
        width: 3rem;
        height: 3rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        border-radius: .8rem;
        background: #ffffff;
    }

    .logo svg {
        width: 34px;
        height: 34px;
    }

    /* JUDUL */
    .hero h1 {
        max-width: 580px;
        margin: 0 0 16px;
        color: #ffffff;
        font-size: 2.25rem;
        line-height: 1.2;
        font-weight: 700;
    }

    .hero-description {
        margin: 0;
        color: #ffffff;
        font-size: 1rem;
        line-height: 1.6;
    }

    /* ROADMAP */
    .roadmap {
        display: block;
        width: 100%;
        max-width: 29rem;
        height: auto;
        margin-top: 3.5rem;
    }

    /* PANEL KANAN */
    .register-right {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
        background: linear-gradient(180deg, #E3ECF9 0%, #F0F5FA 100%);
    }

    /* KOTAK PENDAFTARAN */
    .register-card {
        width: 100% !important;
        max-width: 28.5rem !important;
        padding: 2rem;
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 8px 25px rgba(31, 41, 55, .09);
    }

    .register-card h2 {
        margin: 0 0 1.2rem;
        color: #1F2937;
        font-size: 1.65rem;
        line-height: 1.3;
        font-weight: 700;
    }

    /* FORM */
    .form-group {
        margin-bottom: 1rem;
    }

    .form-group label {
        display: block;
        margin-bottom: .5rem;
        color: #111827;
        font-size: .9rem;
        font-weight: 600;
    }

    .form-group input {
        display: block;
        width: 100%;
        height: 44px;
        padding: .6rem .75rem;
        border: 1px solid #CBD5E1;
        border-radius: .5rem;
        background: #ffffff;
        color: #1F2937;
        font-size: .95rem;
        outline: none;
    }

    .form-group input:focus {
        border-color: #2563EB;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .form-group input::placeholder {
        color: #94A3B8;
    }

    /* TOMBOL DAFTAR */
    .register-button {
        display: block;
        width: 100%;
        height: 44px;
        margin-top: 5px;
        border: none;
        border-radius: .5rem;
        background: linear-gradient(90deg, #1E40AF, #2563EB);
        color: #ffffff;
        font-size: .95rem;
        font-weight: 700;
        cursor: pointer;
        transition: .2s;
    }

    .register-button:hover {
        background: #1E40AF;
    }

    /* LINK LOGIN */
    .login-link {
        margin: 1rem 0 0;
        color: #1F2937;
        font-size: .9rem;
    }

    .login-link a {
        color: #1D4ED8;
        font-weight: 600;
        text-decoration: underline;
    }

    /* PESAN ERROR */
    .error-message {
        padding: 11px;
        margin-bottom: 15px;
        border-radius: 6px;
        background: #FEE2E2;
        color: #B91C1C;
        font-size: .9rem;
    }

    /* RESPONSIVE */
    @media (max-width: 800px) {
        body {
            overflow-y: auto;
        }

        .register-page {
            position: relative;
            display: flex;
            flex-direction: column;
            height: auto;
            min-height: 100vh;
            overflow: visible;
        }

        .hero {
            width: 100%;
            min-height: 340px;
            padding: 45px 30px;
        }

        .hero h1 {
            font-size: 1.8rem;
        }

        .roadmap {
            max-width: 25rem;
            margin-top: 2rem;
        }

        .register-right {
            width: 100%;
            min-height: 450px;
            padding: 40px 20px;
        }

        .register-card {
            max-width: 30rem !important;
        }
    }

    @media (max-width: 480px) {
        .hero {
            min-height: 300px;
            padding: 35px 22px;
        }

        .hero h1 {
            font-size: 1.6rem;
        }

        .hero-description {
            font-size: .9rem;
        }

        .register-right {
            padding: 30px 18px;
        }

        .roadmap {
            max-width: 100%;
        }

        .register-card {
            padding: 25px 20px;
        }

        .register-card h2 {
            font-size: 1.4rem;
        }
    }
</style>

<div class="register-page">

    <!-- PANEL KIRI -->
    <section class="hero">

        <div class="hero-content">

            <a href="{{ url('/akses-staff') }}" class="brand">

                <span class="logo">
                    <svg width="26" height="26" viewBox="0 0 34 34">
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

            <h1>
                Satu tempat untuk semua tahapan pasca-PMB
            </h1>

            <p class="hero-description">
                TOEFL, TBA, verifikasi berkas, hingga orientasi kampus
                tersusun runtut dalam satu dasbor.
            </p>

            <!-- ROADMAP -->
            <svg class="roadmap" viewBox="0 0 250 110">

                <path d="M20 76 L80 45 L145 52 L205 10"
                      fill="none"
                      stroke="#FFFFFF"
                      stroke-width="2"
                      stroke-opacity=".65"
                      stroke-dasharray="2 5"
                      stroke-linecap="round"/>

                <g fill="#FFFFFF">
                    <circle cx="20" cy="76" r="10"/>
                    <circle cx="80" cy="45" r="10"/>
                    <circle cx="145" cy="52" r="10"/>
                    <circle cx="205" cy="10" r="10"/>
                </g>

                <g fill="#1D4ED8"
                   font-size="9"
                   font-weight="bold"
                   text-anchor="middle">

                    <text x="20" y="79">1</text>
                    <text x="80" y="48">2</text>
                    <text x="145" y="55">3</text>
                    <text x="205" y="13">4</text>

                </g>

                <g fill="#FFFFFF"
                   font-size="8"
                   text-anchor="middle">

                    <text x="20" y="96">Berkas</text>
                    <text x="80" y="66">TOEFL</text>
                    <text x="145" y="73">TBA</text>
                    <text x="205" y="28">Orientasi</text>

                </g>

            </svg>

        </div>

    </section>

    <!-- PANEL KANAN -->
    <section class="register-right">

        <div class="register-card">

            <h2>Daftar Mahasiswa Baru</h2>

            @if ($errors->any())
                <div class="error-message">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-group">
                    <label for="name">Nama</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        autocomplete="name"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="email">Email</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        autocomplete="email"
                        required
                    >
                </div>

                <div class="form-group">
                    <label for="password">
                        Password (min. 6 karakter)
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="6"
                        autocomplete="new-password"
                        required
                    >
                </div>

                <button type="submit" class="register-button">
                    Daftar
                </button>

            </form>

            <p class="login-link">
                <a href="{{ route('login') }}">
                    Sudah punya akun? Masuk
                </a>
            </p>

        </div>

    </section>

</div>

@endsection
