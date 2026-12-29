@if($slider->count())
    @php $warna = ['#1E3A8A,#2563EB', '#1E40AF,#38BDF8', '#312E81,#3B82F6', '#0C4A6E,#0EA5E9']; @endphp
    <div class="slider" aria-label="Berita utama">
        @foreach($slider as $p)
            <a class="sl" href="{{ route('info') }}">
                @if($p->foto)
                    <img class="simg" src="{{ $p->foto }}" alt="">
                @else
                    <div class="simg ph" style="background:linear-gradient(135deg,{{ $warna[$p->id % 4] }})"></div>
                @endif
                <div class="sc">
                    <span>{{ $p->tanggal?->translatedFormat('j M Y') }} · {{ $p->lembaga->nama ?? 'Umum' }}</span>
                    <strong>{{ $p->judul }}</strong>
                </div>
            </a>
        @endforeach
    </div>
@endif
