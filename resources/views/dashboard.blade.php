@extends('layouts.portal')
@section('title', 'Dasbor | MABA-Hub')

@section('content')
@if($user->role === 'mahasiswa')
    <section class="hero">
        <div>
            <h1>Halo, {{ $user->name }}</h1>
            <p>Selesaikan semua tahapan pasca-PMB sebelum tenggat.</p>
        </div>
        <div class="ring"><b>{{ $persen }}%</b><span>{{ $selesai }} dari {{ $total }} tahapan selesai</span></div>
    </section>

    @include('partials.slider', ['slider' => $slider])

    <h2 style="margin-top:8px">Berita Terbaru</h2>
    <div class="ngrid">
        @forelse($berita as $p)
            @include('partials.berita', ['p' => $p])
        @empty
            <p class="mu">Belum ada informasi.</p>
        @endforelse
    </div>
    <p><a href="{{ route('info') }}">Lihat semua informasi →</a></p>

    <h2>Perjalanan Anda</h2>
    <div class="card">
        <div class="row" style="justify-content:space-between"><strong>Progres roadmap</strong><span class="mu">{{ $selesai }} dari {{ $total }} tahapan selesai</span></div>
        <div class="bar" role="progressbar" aria-label="Progres roadmap" aria-valuenow="{{ $persen }}" aria-valuemin="0" aria-valuemax="100"><i style="width:{{ $persen }}%"></i></div>
    </div>
    @foreach($tahapans as $t)
        @php $s = $progres[$t->id] ?? 'belum'; @endphp
        <div class="card row">
            <div class="num {{ $s === 'selesai' ? 'd' : '' }}">{{ $t->urutan }}</div>
            <div class="grow">
                <strong>{{ $t->nama }}</strong>
                <div class="mu">{{ $t->lembaga->nama ?? '-' }}@if($t->tenggat) · tenggat {{ $t->tenggat->translatedFormat('j M Y') }}@endif</div>
            </div>
            <span class="bd b-{{ $s }}">{{ ucfirst($s) }}</span>
        </div>
    @endforeach
    <a class="btn pr" href="{{ route('progres.index') }}">Perbarui progres</a>
@else
    @php $menunggu = $user->role === 'admin' ? \App\Models\PermintaanAkses::where('status', 'menunggu')->count() : 0; @endphp
    <section class="hero">
        <div>
            <h1>Halo, {{ $user->name }}</h1>
            <p>Ringkasan data {{ $user->role === 'panitia' ? 'lembaga ' . ($user->lembaga->nama ?? '') : 'sistem' }}.</p>
        </div>
    </section>

    @if($menunggu)
        <div class="card"><strong>{{ $menunggu }} permintaan akses menunggu verifikasi.</strong>
            <a href="{{ route('akses-staff.daftar') }}">Tinjau sekarang</a></div>
    @endif

    <div class="stats">
        @if($user->role === 'admin')
            <div class="card"><span class="mu">Pengguna</span><b>{{ $jmlUser }}</b></div>
            <div class="card"><span class="mu">Lembaga</span><b>{{ $jmlLembaga }}</b></div>
        @endif
        <div class="card"><span class="mu">Tahapan</span><b>{{ $jmlTahapan }}</b></div>
        <div class="card"><span class="mu">Jadwal</span><b>{{ $jmlJadwal }}</b></div>
        <div class="card"><span class="mu">Pengumuman</span><b>{{ $jmlPengumuman }}</b></div>
    </div>
@endif
@endsection
