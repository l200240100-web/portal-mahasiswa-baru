@extends('layouts.portal')
@section('title', 'Informasi | MABA-Hub')

@section('content')
<h1 style="margin-bottom:16px">Informasi Mahasiswa Baru</h1>

@include('partials.slider', ['slider' => $slider])

@if($utama->count())
    <h2>Berita Utama</h2>
    <div class="ngrid big">@foreach($utama as $p) @include('partials.berita', ['p' => $p]) @endforeach</div>
@endif

<h2>Berita Terbaru</h2>
<div class="ngrid">
    @forelse($terbaru as $p) @include('partials.berita', ['p' => $p]) @empty <p class="mu">Belum ada berita.</p> @endforelse
</div>

<h2>Agenda Kegiatan</h2>
@forelse($jadwal as $j)
    <div class="card ag">
        <div class="dt"><b>{{ $j->tanggal->format('j') }}</b><span>{{ $j->tanggal->translatedFormat('M') }}</span></div>
        <div>
            <strong>{{ $j->tahapan->nama ?? '-' }}</strong>
            <div class="mu">{{ collect([$j->gelombang, $j->waktu, $j->lokasi])->filter()->implode(' · ') }}</div>
        </div>
    </div>
@empty
    <p class="mu">Belum ada agenda.</p>
@endforelse

<h2>FAQ</h2>
@foreach($faq as $f)
    <details><summary>{{ $f->pertanyaan }}</summary><p style="margin-top:8px">{{ $f->jawaban }}</p></details>
@endforeach
@endsection
