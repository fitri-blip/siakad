@extends('layouts.app')
@section('title','Rekap Absensi')
@section('content')

<h4 style="font-weight:700;">📋 Rekap Absensi</h4>

<div class="card mt-3"><div class="card-body">
<form method="GET" class="row g-3">
    <div class="col-md-4">
        <select name="jadwal_id" class="form-select" onchange="this.form.submit()">
            <option value="">Pilih Kelas</option>
            @foreach($jadwal as $j)
            <option value="{{$j->id}}" {{$jadwal_id==$j->id?'selected':''}}>
                {{$j->matakuliah->kode_mk}} - {{$j->dosen->nama_lengkap??'-'}}
            </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <input type="date" name="tanggal" class="form-control" value="{{$tanggal}}" onchange="this.form.submit()">
    </div>
</form>
</div></div>

@if($jadwal_id && $absensi->count()>0)
<div class="card mt-3"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>NIM</th><th>Nama</th><th>Status</th><th>Keterangan</th><th>Tanggal</th></tr></thead>
    <tbody>
        @foreach($absensi as $a)
        <tr>
            <td>{{$a->mahasiswa->nim}}</td>
            <td>{{$a->mahasiswa->nama_lengkap}}</td>
            <td>
                <span class="badge bg-{{ $a->status=='hadir'?'success':($a->status=='izin'?'warning':($a->status=='sakit'?'info':'danger')) }}">
                    {{$a->status}}
                </span>
            </td>
            <td>{{$a->keterangan??'-'}}</td>
            <td>{{$a->tanggal}}</td>
        </tr>
        @endforeach
    </tbody>
</table>
</div></div>
@endif
@endsection