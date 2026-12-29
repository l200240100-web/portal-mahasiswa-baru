@extends('layouts.portal')
@section('title', 'Progres Saya | MABA-Hub')

@section('content')
<h1>Progres Saya</h1>
<p class="mu">Perbarui status setiap tahapan.</p>
@foreach($tahapans as $t)
    @php $p = $progres[$t->id] ?? null; @endphp
    <div class="card">
        <strong>{{ $t->urutan }}. {{ $t->nama }}</strong>
        <div class="mu" style="margin-bottom:12px">{{ $t->lembaga->nama ?? '-' }}@if($t->tenggat) · tenggat {{ $t->tenggat->translatedFormat('j M Y') }}@endif</div>
        @if($t->deskripsi)<p class="mu">{{ $t->deskripsi }}</p>@endif
        <form method="POST" action="{{ route('progres.store') }}" class="row" style="align-items:flex-start">
            @csrf
            <input type="hidden" name="tahapan_id" value="{{ $t->id }}">
            <div style="flex:0 0 170px">
                <select name="status" aria-label="Status {{ $t->nama }}">
                    @foreach(['belum', 'terjadwal', 'selesai'] as $s)<option value="{{ $s }}" @selected(($p->status ?? 'belum') === $s)>{{ ucfirst($s) }}</option>@endforeach
                </select>
            </div>
            <div class="grow"><input name="catatan" value="{{ $p->catatan ?? '' }}" placeholder="Catatan (opsional)" aria-label="Catatan {{ $t->nama }}"></div>
            <button class="btn pr">Simpan</button>
        </form>
        @if($p)
            <form method="POST" action="{{ route('progres.destroy', $p->id) }}" onsubmit="return confirm('Reset progres tahapan ini?')">
                @csrf @method('DELETE')<button class="btn dg">Reset</button></form>
        @endif
    </div>
@endforeach
@endsection
