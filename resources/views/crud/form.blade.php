@extends('layouts.portal')
@section('title', ($item->exists ? 'Edit ' : 'Tambah ') . $c['title'] . ' | MABA-Hub')

@section('content')
<h1 style="margin-bottom:16px">{{ $item->exists ? 'Edit' : 'Tambah' }} {{ $c['title'] }}</h1>
<form class="card" method="POST" enctype="multipart/form-data"
      action="{{ $item->exists ? route($c['route'] . '.update', $item->id) : route($c['route'] . '.store') }}">
    @csrf
    @if($item->exists) @method('PUT') @endif

    @foreach($c['fields'] as $name => $f)
        @php
            [$label, $type] = $f;
            $val = $type === 'password' ? '' : old($name, $item->$name);
            if ($val instanceof \Carbon\CarbonInterface) $val = $val->format('Y-m-d');
        @endphp

        @if($type === 'checkbox')
            <div class="ck">
                <input type="checkbox" id="{{ $name }}" name="{{ $name }}" value="1" @checked(old($name, $item->$name))>
                <label for="{{ $name }}">{{ $label }}</label>
            </div>
        @else
            <label for="{{ $name }}">{{ $label }}</label>
            @if($type === 'textarea')
                <textarea id="{{ $name }}" name="{{ $name }}" rows="4">{{ $val }}</textarea>
            @elseif($type === 'select')
                <select id="{{ $name }}" name="{{ $name }}">
                    <option value="">–</option>
                    @foreach($f[3] as $k => $t)<option value="{{ $k }}" @selected((string) $val === (string) $k)>{{ $t }}</option>@endforeach
                </select>
            @elseif($type === 'file')
                @if($item->$name)<img src="{{ $item->$name }}" alt="Foto saat ini" style="max-width:200px;border-radius:10px;display:block;margin-bottom:8px">@endif
                <input id="{{ $name }}" type="file" name="{{ $name }}" accept="image/*">
            @else
                <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ $val }}" @if($type === 'password') autocomplete="new-password" @endif>
            @endif
        @endif
    @endforeach

    <div class="row" style="gap:8px">
        <button class="btn pr">Simpan</button>
        <a class="btn ol" href="{{ route($c['route'] . '.index') }}">Batal</a>
    </div>
</form>
@endsection
