@extends('layouts.app')
@section('title','Dashboard Mahasiswa')
@section('content')
<h4 style="font-weight:700;">Selamat Datang, {{ $mhs->nama_lengkap }}! 👋</h4>
<div class="row mt-4">
    <div class="col-md-4 mb-3"><div class="stat-card" style="background:linear-gradient(135deg,#4361ee,#3a56d4);"><div class="stat-icon"><i class="bi bi-person"></i></div><div class="stat-label">NIM</div><div class="stat-value" style="font-size:1.5rem;">{{ $mhs->nim }}</div></div></div>
    <div class="col-md-4 mb-3"><div class="stat-card" style="background:linear-gradient(135deg,#2ec4b6,#1a936f);"><div class="stat-icon"><i class="bi bi-building"></i></div><div class="stat-label">Prodi</div><div class="stat-value" style="font-size:1.2rem;">{{ $mhs->prodi->nama_prodi ?? '-' }}</div></div></div>
    <div class="col-md-4 mb-3"><div class="stat-card" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);"><div class="stat-icon"><i class="bi bi-check-circle"></i></div><div class="stat-label">Status</div><div class="stat-value">{{ ucfirst($mhs->status) }}</div></div></div>
</div>
<div class="alert alert-info rounded-3 mt-3">📢 Silakan isi KRS melalui menu <strong>KRS Online</strong>.</div>
@endsection