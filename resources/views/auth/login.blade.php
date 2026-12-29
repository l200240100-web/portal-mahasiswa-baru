
    @extends('layouts.app')

    @section('title', 'Login | MABA-Hub')

    @section('content')

    <style>
        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0 !important;
            padding: 0 !important;
            min-height: 100%;
            font-family: Arial, sans-serif;
        }

        body {
            overflow-x: hidden;
        }

        /* LAYOUT UTAMA */
        .login-page {
            width: 100%;
            min-height: 100vh;
            display: flex;
            background: linear-gradient(180deg, #D3DCF6, #F4F6FB);
        }

        /* PANEL KIRI */
        .hero {
            position: relative;
            overflow: hidden;
            width: 52.5%;
            min-height: 100vh;
            padding: 3rem 3.5rem;
            display: flex;
            flex-direction: column;
            justify-content: center;
            color: #ffffff;
            background: linear-gradient(145deg, #1E3A8A, #2563EB);
        }

        .hero::after {
            content: "";
            position: absolute;
            right: -5rem;
            bottom: -9rem;
            width: 20rem;
            height: 20rem;
            border-radius: 50%;
            background: rgba(255,255,255,.10);
            pointer-events: none;
        }

        /* LOGO YANG BISA DIKLIK */
        .brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            width: fit-content;
            margin-bottom: 1.5rem;
            color: #ffffff;
            font-size: 1.6rem;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            position: relative;
            z-index: 2;
            transition: opacity .2s;
        }

        .brand:hover {
            color: #ffffff;
            opacity: .85;
        }

        .logo {
            width: 3rem;
            height: 3rem;
            flex-shrink: 0;
            border-radius: .8rem;
            background: #ffffff;
            display: grid;
            place-items: center;
        }

        .hero h1 {
            max-width: 35rem;
            font-size: 2.25rem;
            line-height: 1.2;
            font-weight: 700;
            margin: 0 0 1rem;
        }

        .hero-description {
            max-width: 35rem;
            font-size: 1rem;
            line-height: 1.6;
            margin: 0;
        }

        /* ROADMAP */
        .alur {
            display: block;
            width: 100%;
            max-width: 29rem;
            margin-top: 3.5rem;
            position: relative;
            z-index: 1;
        }

        /* PANEL KANAN */
        .login-right {
            width: 47.5%;
            min-height: 100vh;
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(180deg, #D3DCF6, #F4F6FB);
        }

        /* KARTU LOGIN */
        .login-card {
            width: 100%;
            max-width: 28.5rem;
            padding: 2rem;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 8px 25px rgba(0,0,0,.08);
        }

        .login-card h2 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #111827;
            margin: 0 0 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: .5rem;
            font-size: .9rem;
            font-weight: 600;
            color: #111827;
        }

        .form-group input {
            width: 100%;
            height: 44px;
            padding: .6rem .75rem;
            border: 1px solid #94A3B8;
            border-radius: .5rem;
            font-size: .95rem;
            background: #ffffff;
        }

        .form-group input:focus {
            outline: none;
            border-color: #2563EB;
            box-shadow: 0 0 0 3px rgba(37,99,235,.12);
        }

        .login-button {
            width: 100%;
            padding: .75rem;
            border: none;
            border-radius: .5rem;
            background: linear-gradient(90deg, #1E40AF, #2563EB);
            color: #ffffff;
            font-size: .95rem;
            font-weight: 700;
            cursor: pointer;
        }

        .login-button:hover {
            background: #1E40AF;
        }

        .register-link {
            margin: 1rem 0 0;
            font-size: .9rem;
        }

        .register-link a {
            color: #1D4ED8;
            font-weight: 600;
        }

        .error-message {
            padding: .75rem;
            margin-bottom: 1rem;
            border-radius: .5rem;
            background: #FEE2E2;
            color: #B91C1C;
            font-size: .9rem;
        }

        /* RESPONSIVE */
        @media (max-width: 991px) {
            .login-page {
                flex-direction: column;
            }

            .hero {
                width: 100%;
                min-height: auto;
                padding: 3rem 2rem;
            }

            .hero h1 {
                font-size: 1.8rem;
            }

            .alur {
                max-width: 25rem;
                margin-top: 2rem;
            }

            .login-right {
                width: 100%;
                min-height: auto;
                padding: 2.5rem 1rem;
            }

            .login-card {
                max-width: 30rem;
            }
        }

        @media (max-width: 480px) {
            .hero {
                padding: 2rem 1.5rem;
            }

            .hero h1 {
                font-size: 1.6rem;
            }

            .brand {
                font-size: 1.35rem;
            }

            .login-card {
                padding: 1.5rem;
            }
        }
    </style>

    <div class="login-page">

        <!-- PANEL KIRI -->
        <section class="hero">

            <!-- LOGO MABA-HUB MENUJU AKSES STAF -->
            <a href="{{ url('/akses-staff') }}" class="brand">

                <span class="logo">
                    <svg width="34" height="34" viewBox="0 0 34 34"
                        aria-hidden="true">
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
                TOEFL, TBA, verifikasi berkas, hingga orientasi
                kampus tersusun runtut dalam satu dasbor.
            </p>

            <!-- ILUSTRASI ROADMAP -->
            <svg class="alur" viewBox="0 0 460 190"
                role="img"
                aria-label="Alur Berkas, TOEFL, TBA, Orientasi">

                <path d="M42 135 157 77 283 88 398 20"
                    fill="none"
                    stroke="#ffffff"
                    stroke-opacity=".55"
                    stroke-width="5"
                    stroke-linecap="round"
                    stroke-dasharray="0 13"/>

                <g fill="#ffffff">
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

                    <g fill="#ffffff" font-size="14">
                        <text x="42" y="174">Berkas</text>
                        <text x="157" y="116">TOEFL</text>
                        <text x="283" y="127">TBA</text>
                        <text x="398" y="59">Orientasi</text>
                    </g>
                </g>
            </svg>

        </section>

        <!-- PANEL KANAN -->
        <section class="login-right">

            <div class="login-card">

                <h2>Masuk</h2>

                @if ($errors->any())
                    <div class="error-message">
                        {{ $errors->first() }}
                    </div>
                @endif
                @if (session('success'))
                    <div class="error-message" style="background:#DCFCE7;color:#166534;border-color:#86EFAC">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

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
                        <label for="password">Password</label>

                        <input
                            type="password"
                            id="password"
                            name="password"
                            autocomplete="current-password"
                            required
                        >
                    </div>

                    <button type="submit" class="login-button">
                        Masuk
                    </button>

                </form>

                <p class="register-link">
                    <a href="{{ route('register') }}">
                        Belum punya akun? Daftar sebagai mahasiswa baru
                    </a>
                </p>

            </div>

        </section>

    </div>

    @endsection
