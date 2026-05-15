@extends('layouts.app')
@section('title','Dashboard Dosen')
@section('content')
<h4 style="font-weight:700;">Selamat Datang, {{ $dosen->nama_lengkap ?? auth()->user()->username }}! 👨‍🏫</h4>
<div class="row mt-4">
    <div class="col-md-4 mb-3"><div class="stat-card" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);"><div class="stat-icon"><i class="bi bi-calendar-week"></i></div><div class="stat-label">Jadwal Mengajar</div><div class="stat-value">{{ $jadwal->count() }} Kelas</div></div></div>
</div>
@if($jadwal->count()>0)
<div class="card"><div class="card-header">📅 Jadwal Aktif</div><div class="card-body p-0">
<table class="table table-hover"><thead><tr><th>MK</th><th>Kelas</th><th>Hari</th><th>Jam</th><th>Ruangan</th></tr></thead>
<tbody>@foreach($jadwal as $j)<tr><td><strong>{{ $j->matakuliah->kode_mk }}</strong> - {{ $j->matakuliah->nama_mk }}</td><td>{{ $j->kelas }}</td><td>{{ $j->hari }}</td><td>{{ $j->jam_mulai }}-{{ $j->jam_selesai }}</td><td>{{ $j->ruangan->nama_ruangan ?? '-' }}</td></tr>@endforeach</tbody></table>
</div></div>
@endif
@endsection