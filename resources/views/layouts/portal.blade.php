<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'MABA-Hub')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root{--pr:#2563EB;--pr2:#1E40AF;--tx:#0F172A;--mu:#475569;--bd:#E2E8F0;--sf:#fff}
        *{box-sizing:border-box}
        body{margin:0;font-family:Inter,Arial,sans-serif;color:var(--tx);line-height:1.5;background-color:#F4F6FB;
             background-image:linear-gradient(180deg,#DCE6FB 0,#F4F6FB 520px);background-repeat:no-repeat}
        h1{font-size:26px;margin:0 0 4px}h2{font-size:18px;margin:24px 0 10px}h3{margin:0}p{margin:0 0 12px}
        a{color:var(--pr)}.mu{color:var(--mu);font-size:14px}
        /* NAVBAR */
        .nav{background:linear-gradient(110deg,#203f91,#2861ed);color:#fff;padding:8px 24px;display:flex;align-items:center;gap:16px;flex-wrap:wrap}
        .brand{display:flex;align-items:center;gap:10px;color:#fff;text-decoration:none;font-size:21px;font-weight:800}
        .brand span.lg{width:38px;height:38px;border-radius:10px;background:#fff;display:grid;place-items:center}
        .menu{display:flex;gap:4px;flex-wrap:wrap;flex:1}
        .menu a{color:#fff;text-decoration:none;font-size:14px;min-height:44px;padding:0 13px;display:inline-flex;align-items:center;border-radius:10px;transition:.2s}
        .menu a:hover,.menu a.on{background:rgba(255,255,255,.22)}
        .cnt{background:rgba(255,255,255,.28);border-radius:999px;font-size:12px;font-weight:700;padding:1px 8px;margin-left:6px}
        .acc{display:flex;align-items:center;gap:12px;font-size:13px}
        .out{background:#fff;color:#20489e;border:0;border-radius:10px;padding:0 18px;min-height:44px;font:600 14px Inter,Arial,sans-serif;cursor:pointer}
        .wrap{max-width:1100px;margin:0 auto;padding:24px}
        .alert{padding:12px 16px;border-radius:12px;margin-bottom:16px;font-size:14px}
        .alert.ok{background:#DCFCE7;color:#166534}.alert.er{background:#FEE2E2;color:#991B1B}
        /* KARTU, HERO, STATISTIK */
        .card{background:var(--sf);border:1px solid var(--bd);border-radius:16px;padding:18px 20px;margin-bottom:12px;box-shadow:0 1px 3px rgba(15,23,42,.06),0 8px 24px rgba(15,23,42,.05)}
        .hero{position:relative;overflow:hidden;background:linear-gradient(110deg,#203f91,#2861ed);color:#fff;border-radius:20px;padding:28px;margin-bottom:24px;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap}
        .hero h1,.hero p{color:#fff;margin:0}.hero p{margin-top:6px}
        .hero::after{content:"";position:absolute;right:-60px;top:-60px;width:220px;height:220px;border-radius:50%;background:rgba(255,255,255,.1)}
        .ring{position:relative;z-index:1;text-align:center;background:rgba(15,23,42,.3);border-radius:16px;padding:12px 22px}.ring b{display:block;font-size:34px;line-height:1.1}.ring span{font-size:13px}
        .stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:13px}
        .stats .card{background:linear-gradient(135deg,#fff,#E8EFFD);margin:0}.stats b{display:block;font-size:33px;color:var(--pr)}
        /* TOMBOL & FORM */
        .btn{min-height:44px;padding:0 18px;border-radius:10px;border:1px solid transparent;font:600 14px Inter,Arial,sans-serif;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;text-decoration:none}
        .btn.pr{background:linear-gradient(135deg,var(--pr2),var(--pr));color:#fff}.btn.ol{background:#fff;color:var(--pr);border-color:var(--pr)}.btn.dg{background:#fff;color:#B91C1C;border-color:#B91C1C}
        .btn[disabled]{opacity:.4;cursor:not-allowed}
        label{display:block;font-size:14px;font-weight:600;margin:0 0 6px}
        input:not([type=checkbox]),select,textarea{width:100%;min-height:44px;padding:8px 12px;border:1px solid #94A3B8;border-radius:10px;background:#fff;font:15px Inter,Arial,sans-serif;margin-bottom:14px;color:var(--tx)}
        input:focus,select:focus,textarea:focus{outline:2px solid var(--pr);outline-offset:1px}
        .ck{display:flex;align-items:center;gap:8px;margin-bottom:14px}.ck input{width:20px;height:20px;margin:0}.ck label{margin:0;font-weight:500}
        .top{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:16px}
        .row{display:flex;gap:16px;align-items:center;flex-wrap:wrap}.grow{flex:1 1 200px}
        /* TABEL */
        .tw{overflow-x:auto;background:#fff;border:1px solid var(--bd);border-radius:16px}
        table{border-collapse:collapse;width:100%}th,td{padding:12px 16px;text-align:left;border-bottom:1px solid var(--bd);font-size:14px;vertical-align:middle}
        th{background:#EEF3FE;color:var(--mu)}tr:last-child td{border-bottom:0}
        .act{white-space:nowrap}.act form{display:inline}
        /* TAHAPAN & PROGRES */
        .num{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;flex:none;border:2px solid #94A3B8}
        .num.d{background:linear-gradient(135deg,var(--pr2),var(--pr));color:#fff;border-color:var(--pr)}
        .bd{font-size:13px;font-weight:600;padding:4px 12px;border-radius:999px}
        .b-selesai{background:#DCFCE7;color:#166534}.b-terjadwal{background:#FEF3C7;color:#92400E}.b-belum{background:#E2E8F0;color:#334155}
        .bar{height:12px;border-radius:6px;background:#E2E8F0;margin-top:10px}.bar i{display:block;height:12px;border-radius:6px;background:linear-gradient(90deg,#1E40AF,#38BDF8)}
        /* BERITA, SLIDER, AGENDA */
        .ngrid{display:grid;grid-template-columns:repeat(auto-fill,minmax(260px,1fr));gap:16px;margin-bottom:8px}.ngrid.big{grid-template-columns:repeat(auto-fill,minmax(340px,1fr))}
        .nc{background:#fff;border:1px solid var(--bd);border-radius:16px;overflow:hidden;box-shadow:0 1px 3px rgba(15,23,42,.06),0 8px 24px rgba(15,23,42,.05);transition:transform .25s ease,box-shadow .25s ease}
        .nc:hover{transform:translateY(-4px);box-shadow:0 14px 34px rgba(30,58,138,.2)}
        .ph0{overflow:hidden}.nimg{display:block;width:100%;height:160px;object-fit:cover;transition:transform .6s ease}.big .nimg{height:210px}
        .nc:hover .nimg,.sl:hover .simg{transform:scale(1.07)}
        .ph{position:relative;overflow:hidden}.ph::after{content:"";position:absolute;right:-30px;bottom:-40px;width:150px;height:150px;border-radius:50%;background:rgba(255,255,255,.14)}
        .nb{padding:14px 16px}.nb h3{font-size:16px;margin:6px 0 4px;line-height:1.35}
        .nb p{margin:6px 0 0;font-size:14px;display:-webkit-box;-webkit-line-clamp:3;-webkit-box-orient:vertical;overflow:hidden}
        .pn{display:inline-flex;align-items:center;gap:4px;font-size:12px;font-weight:600;color:var(--mu)}
        .slider{display:flex;gap:12px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;margin-bottom:24px;border-radius:20px}.slider::-webkit-scrollbar{display:none}
        .sl{position:relative;flex:0 0 100%;scroll-snap-align:start;height:260px;border-radius:20px;overflow:hidden;color:#fff;text-decoration:none;display:block}
        .simg{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;transition:transform .6s ease}
        .sc{position:absolute;left:0;right:0;bottom:0;padding:56px 24px 20px;background:linear-gradient(transparent,rgba(15,23,42,.9))}.sc span{font-size:13px}.sc strong{display:block;font-size:22px;line-height:1.3}
        .ag{display:flex;gap:14px;align-items:center}.dt{flex:none;width:64px;text-align:center;background:linear-gradient(135deg,var(--pr2),var(--pr));color:#fff;border-radius:12px;padding:8px 0}
        .dt b{display:block;font-size:24px;line-height:1}.dt span{font-size:12px;text-transform:uppercase}
        details{background:#fff;border:1px solid var(--bd);border-radius:12px;padding:12px 16px;margin-bottom:8px}summary{cursor:pointer;font-weight:600}
        dialog{border:0;border-radius:16px;padding:24px;max-width:420px;width:calc(100% - 40px);box-shadow:0 20px 50px rgba(0,0,0,.3)}dialog::backdrop{background:rgba(15,23,42,.55)}
        @media(prefers-reduced-motion:reduce){.nc,.nimg,.simg{transition:none}.nc:hover{transform:none}.nc:hover .nimg,.sl:hover .simg{transform:none}}
    </style>
</head>
<body>
@php
    $u = auth()->user();
    $role = $u->role;
    $pend = $role === 'admin' ? \App\Models\PermintaanAkses::where('status', 'menunggu')->count() : 0;
    $popup = $pend > 0 && session()->pull('popup_akses');
    $menus = [
        'admin' => [['dashboard', 'Dasbor', 'dashboard'], ['pengguna.index', 'Pengguna', 'pengguna.*'], ['lembaga.index', 'Lembaga', 'lembaga.*'],
            ['faq.index', 'FAQ', 'faq.*'], ['tahapan.index', 'Tahapan', 'tahapan.*'], ['jadwal.index', 'Jadwal', 'jadwal.*'],
            ['pengumuman.index', 'Pengumuman', 'pengumuman.*'], ['akses-staff.daftar', 'Permintaan Akses', 'akses-staff.*']],
        'panitia' => [['dashboard', 'Dasbor', 'dashboard'], ['tahapan.index', 'Tahapan', 'tahapan.*'], ['jadwal.index', 'Jadwal', 'jadwal.*'],
            ['pengumuman.index', 'Pengumuman', 'pengumuman.*']],
        'mahasiswa' => [['dashboard', 'Dasbor', 'dashboard'], ['info', 'Informasi', 'info'], ['progres.index', 'Progres Saya', 'progres.*']],
    ][$role] ?? [];
    $namaPeran = ['admin' => 'Admin', 'panitia' => 'Panitia', 'mahasiswa' => 'Mahasiswa Baru'][$role] ?? $role;
@endphp
<header class="nav">
    <a class="brand" href="{{ route('dashboard') }}" aria-label="MABA-Hub, ke dasbor">
        <span class="lg"><svg width="30" height="30" viewBox="0 0 34 34" aria-hidden="true"><path d="M17 6 2 13l15 7 15-7z" fill="#1D4ED8"/><path d="M8 18v6c5 5 13 5 18 0v-6l-9 4z" fill="#60A5FA"/><path d="M30 14v10" stroke="#F59E0B" stroke-width="2.5"/></svg></span>
        <span>MABA-Hub</span>
    </a>
    <nav class="menu">
        @foreach($menus as [$r, $label, $pola])
            <a href="{{ route($r) }}" class="{{ request()->routeIs($pola) ? 'on' : '' }}">{{ $label }}@if($r === 'akses-staff.daftar' && $pend)<span class="cnt">{{ $pend }}</span>@endif</a>
        @endforeach
    </nav>
    <div class="acc">
        <span>{{ $u->name }} · {{ $namaPeran }}</span>
        <form action="{{ route('logout') }}" method="POST">@csrf<button type="submit" class="out">Keluar</button></form>
    </div>
</header>

<main class="wrap">
    @if(session('ok'))<div class="alert ok" role="status">{{ session('ok') }}</div>@endif
    @if($errors->any())<div class="alert er" role="alert">@foreach($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div>@endif
    @yield('content')
</main>

@if($popup)
<dialog id="dlg" aria-labelledby="dlg-t">
    <h2 id="dlg-t" style="margin:0 0 8px">Permintaan akses baru</h2>
    <p>{{ $pend }} orang meminta akses staf dan menunggu verifikasi Anda.</p>
    <div class="row" style="gap:8px">
        <a class="btn pr" href="{{ route('akses-staff.daftar') }}">Tinjau sekarang</a>
        <button type="button" class="btn ol" onclick="document.getElementById('dlg').close()">Nanti</button>
    </div>
</dialog>
<script>document.getElementById('dlg').showModal();</script>
@endif
<script>
    // Slider berita bergeser otomatis tiap 5 detik (berhenti saat kursor di atasnya)
    setInterval(function () {
        var s = document.querySelector('.slider');
        if (!s || matchMedia('(prefers-reduced-motion:reduce)').matches || s.matches(':hover')) return;
        var w = s.clientWidth + 12;
        s.scrollTo({left: s.scrollLeft + w > s.scrollWidth - 4 ? 0 : s.scrollLeft + w, behavior: 'smooth'});
    }, 5000);
</script>
@stack('scripts')
</body>
</html>
