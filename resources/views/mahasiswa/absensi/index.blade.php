@extends('layouts.app')
@section('title','Riwayat Absensi')
@section('content')
<h4 style="font-weight:700;">📋 Riwayat Absensi</h4>
<div class="card mt-3"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>Tanggal</th><th>MK</th><th>Dosen</th><th>Status</th></tr></thead>
    <tbody>
        @forelse($absensi as $a)
        <tr>
            <td>{{$a->tanggal}}</td>
            <td>{{$a->jadwal->matakuliah->kode_mk}} - {{$a->jadwal->matakuliah->nama_mk}}</td>
            <td>{{$a->jadwal->dosen->nama_lengkap??'-'}}</td>
            <td><span class="badge bg-{{$a->status=='hadir'?'success':($a->status=='izin'?'warning':($a->status=='sakit'?'info':'danger'))}}">{{ucfirst($a->status)}}</span></td>
        </tr>
        @empty
        <tr><td colspan="4" class="text-center py-4 text-muted">Belum ada data absensi.</td></tr>
        @endforelse
    </tbody>
</table>
</div></div>
@endsection