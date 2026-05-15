@extends('layouts.app')
@section('title','KRS Online')
@section('content')
<h4 style="font-weight:700;">📝 KRS Online</h4>
@if(!$periode)<div class="alert alert-warning rounded-3">Periode KRS belum dibuka.</div>@else
<div class="alert alert-info rounded-3 d-flex align-items-center">
    <i class="bi bi-megaphone-fill me-2 fs-5"></i>
    <div><strong>{{ $periode->nama_periode }}</strong> | SKS Diambil: {{ $totalSKSDiambil }}</div>
</div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>Kode</th><th>Nama MK</th><th class="text-center">SKS</th><th>Hari</th><th>Dosen</th><th class="text-center">Aksi</th></tr></thead>
    <tbody>
        @foreach($daftarMK as $mk) @php $sdh=$krsSaya->where('jadwal_id',$mk->id)->first(); @endphp
        <tr>
            <td><span class="badge bg-primary">{{ $mk->matakuliah->kode_mk }}</span></td>
            <td><strong>{{ $mk->matakuliah->nama_mk }}</strong></td>
            <td class="text-center">{{ $mk->matakuliah->sks }}</td>
            <td>{{ $mk->hari }} {{ $mk->jam_mulai }}</td>
            <td>{{ $mk->dosen->nama_lengkap ?? '-' }}</td>
            <td class="text-center">
                @if($sdh)<span class="badge bg-success me-1">Diambil</span><a href="{{ route('mahasiswa.krs.batal',$sdh->id) }}" class="btn btn-danger btn-sm rounded-pill">Batal</a>
                @else<form method="POST" action="{{ route('mahasiswa.krs.store') }}" style="display:inline">@csrf<input type="hidden" name="jadwal_id" value="{{$mk->id}}"><button class="btn btn-primary btn-sm rounded-pill">Ambil</button></form>@endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
</div></div>
@endif
@endsection