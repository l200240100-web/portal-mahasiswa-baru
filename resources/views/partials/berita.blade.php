@php
    $warna = ['#1E3A8A,#2563EB', '#1E40AF,#38BDF8', '#312E81,#3B82F6', '#0C4A6E,#0EA5E9'][$p->id % 4];
@endphp
<article class="nc">
    <div class="ph0">
        @if($p->foto)
            <img class="nimg" src="{{ $p->foto }}" alt="">
        @else
            <div class="nimg ph" style="background:linear-gradient(135deg,{{ $warna }})"></div>
        @endif
    </div>
    <div class="nb">
        @if($p->penting)
            <span class="pn"><svg width="13" height="13" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6l-1 6 3 3v2h-5v7l-1 1-1-1v-7H5v-2l3-3-1-6z" fill="currentColor"/></svg>Disematkan</span>
        @endif
        <h3>{{ $p->judul }}</h3>
        <div class="mu">{{ $p->tanggal?->translatedFormat('j M Y') }} · {{ $p->lembaga->nama ?? 'Umum' }}</div>
        <p>{{ $p->isi }}</p>
        @if($p->link && preg_match('#^https?://#i', $p->link))
            <p style="margin-top:8px"><a href="{{ $p->link }}" target="_blank" rel="noopener noreferrer">Buka tautan ↗</a></p>
        @endif
    </div>
</article>
