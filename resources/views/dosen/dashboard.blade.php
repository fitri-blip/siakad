@extends('layouts.app')
@section('title','Dashboard Dosen')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="font-weight:700;">👨‍🏫 Dashboard Dosen</h4>
        <p class="text-muted mb-0">Selamat datang, {{ $dosen->nama_lengkap ?? auth()->user()->username }}!</p>
    </div>
</div>

<div class="row mb-4">
    <div class="col-md-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);">
            <div class="stat-icon"><i class="bi bi-calendar-week"></i></div>
            <div class="stat-label">Jadwal Mengajar</div>
            <div class="stat-value">{{ $jadwal->count() }}</div>
            <div class="stat-desc">Kelas Aktif</div>
        </div>
    </div>
</div>

@if($jadwal->count() > 0)
<div class="card">
    <div class="card-header"><i class="bi bi-calendar3 me-2"></i>Jadwal Mengajar Aktif</div>
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr><th>MK</th><th>Kelas</th><th>Hari</th><th>Jam</th><th>Ruangan</th></tr>
            </thead>
            <tbody>
                @foreach($jadwal as $j)
                <tr>
                    <td><strong>{{ $j->matakuliah->kode_mk }}</strong> - {{ $j->matakuliah->nama_mk }}</td>
                    <td><span class="badge bg-secondary">{{ $j->kelas }}</span></td>
                    <td>{{ $j->hari }}</td>
                    <td>{{ $j->jam_mulai }} - {{ $j->jam_selesai }}</td>
                    <td>{{ $j->ruangan->nama_ruangan ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@else
<div class="alert alert-info rounded-3"><i class="bi bi-info-circle me-2"></i>Belum ada jadwal mengajar.</div>
@endif
@endsection