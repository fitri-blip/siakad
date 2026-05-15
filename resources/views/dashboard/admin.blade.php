@extends('layouts.app')
@section('title','Dashboard Admin')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 style="font-weight:700;">Dashboard Admin</h4><p class="text-muted mb-0">Selamat datang kembali!</p></div>
</div>
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#4361ee,#3a56d4);"><div class="stat-icon"><i class="bi bi-people-fill"></i></div><div class="stat-label">Mahasiswa</div><div class="stat-value">{{ $jmlMahasiswa }}</div></div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#2ec4b6,#1a936f);"><div class="stat-icon"><i class="bi bi-person-badge"></i></div><div class="stat-label">Dosen</div><div class="stat-value">{{ $jmlDosen }}</div></div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#4cc9f0,#0096c7);"><div class="stat-icon"><i class="bi bi-book"></i></div><div class="stat-label">Mata Kuliah</div><div class="stat-value">{{ $jmlMK }}</div></div>
    </div>
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="stat-card" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);"><div class="stat-icon"><i class="bi bi-calendar-check"></i></div><div class="stat-label">Periode Aktif</div><div class="stat-value">{{ $jmlPeriode }}</div></div>
    </div>
</div>
<div class="card"><div class="card-header">Menu Cepat</div><div class="card-body">
<div class="row g-3">
    <div class="col-6 col-md-3"><a href="{{ route('admin.periode.index') }}" class="btn btn-outline-primary w-100 rounded-pill">📅 Periode KRS</a></div>
    <div class="col-6 col-md-3"><a href="{{ route('admin.matakuliah.index') }}" class="btn btn-outline-success w-100 rounded-pill">📚 Mata Kuliah</a></div>
    <div class="col-6 col-md-3"><a href="{{ route('admin.jadwal.index') }}" class="btn btn-outline-info w-100 rounded-pill">📅 Jadwal</a></div>
    <div class="col-6 col-md-3"><a href="{{ route('admin.nilai.index') }}" class="btn btn-outline-warning w-100 rounded-pill">📝 Nilai</a></div>
</div></div></div>
@endsection