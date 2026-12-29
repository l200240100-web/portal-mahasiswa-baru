@extends('layouts.portal')
@section('title', $c['title'] . ' | MABA-Hub')

@section('content')
<div class="top">
    <h1>{{ $c['title'] }}</h1>
    <a class="btn pr" href="{{ route($c['route'] . '.create') }}">+ Tambah</a>
</div>
<div class="tw">
    <table>
        <thead><tr>@foreach($c['columns'] as $label)<th>{{ $label }}</th>@endforeach<th>Aksi</th></tr></thead>
        <tbody>
        @forelse($items as $i)
            <tr>
                @foreach($c['columns'] as $key => $label)
                    @php $v = data_get($i, $key); @endphp
                    <td>
                        @if($key === 'link') {{ $v ? 'Ada' : '–' }}
                        @elseif(is_bool($v)) {{ $v ? 'Ya' : 'Tidak' }}
                        @elseif($v instanceof \Carbon\CarbonInterface) {{ $v->translatedFormat('j M Y') }}
                        @else {{ \Illuminate\Support\Str::limit((string) ($v ?? '–'), 70) }}
                        @endif
                    </td>
                @endforeach
                <td class="act">
                    @if($c['route'] === 'pengumuman')
                        <form method="POST" action="{{ route('pengumuman.pin', $i->id) }}">@csrf
                            <button class="btn ol">{{ $i->penting ? 'Lepas pin' : 'Sematkan' }}</button></form>
                    @endif
                    <a class="btn ol" href="{{ route($c['route'] . '.edit', $i->id) }}">Edit</a>
                    <form method="POST" action="{{ route($c['route'] . '.destroy', $i->id) }}" onsubmit="return confirm('Hapus data ini?')">
                        @csrf @method('DELETE')
                        <button class="btn dg" @disabled($c['route'] === 'pengguna' && $i->id === auth()->id())>Hapus</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr><td colspan="{{ count($c['columns']) + 1 }}" class="mu">Belum ada data.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection
