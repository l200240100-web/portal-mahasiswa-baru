@extends('layouts.portal')
@section('title', 'Permintaan Akses | MABA-Hub')

@section('content')
<h1>Permintaan Akses</h1>
<p class="mu">Setujui permintaan staf dan tentukan perannya. Peran dan lembaga bisa diubah sebelum disetujui.</p>

@forelse($menunggu as $q)
    <div class="card">
        <strong>{{ $q->name }}</strong> <span class="mu">{{ $q->email }}</span>
        <div class="mu" style="margin:4px 0 12px">Mengajukan: {{ ucfirst($q->peran) }}@if($q->lembaga) · {{ $q->lembaga->nama }}@endif</div>
        <form method="POST" action="{{ route('akses-staff.setujui', $q->id) }}" class="row" style="align-items:flex-end">
            @csrf
            <div style="flex:0 0 180px"><label>Peran
                <select name="peran"><option value="panitia" @selected($q->peran === 'panitia')>Panitia</option><option value="admin" @selected($q->peran === 'admin')>Admin</option></select></label></div>
            <div style="flex:0 0 240px"><label>Lembaga (untuk Panitia)
                <select name="lembaga_id"><option value="">–</option>@foreach($lembagas as $l)<option value="{{ $l->id }}" @selected($q->lembaga_id == $l->id)>{{ $l->nama }}</option>@endforeach</select></label></div>
            <button class="btn pr" style="margin-bottom:14px">Setujui</button>
        </form>
        <form method="POST" action="{{ route('akses-staff.tolak', $q->id) }}">@csrf<button class="btn dg">Tolak</button></form>
    </div>
@empty
    <p class="mu">Tidak ada permintaan yang menunggu.</p>
@endforelse

@if($riwayat->count())
    <h2>Riwayat</h2>
    <div class="tw"><table>
        <thead><tr><th>Nama</th><th>Email</th><th>Peran diajukan</th><th>Status</th></tr></thead>
        <tbody>@foreach($riwayat as $q)<tr><td>{{ $q->name }}</td><td>{{ $q->email }}</td><td>{{ ucfirst($q->peran) }}</td><td>{{ ucfirst($q->status) }}</td></tr>@endforeach</tbody>
    </table></div>
@endif
@endsection
