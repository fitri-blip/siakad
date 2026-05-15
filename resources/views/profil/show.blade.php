@extends('layouts.app')
@section('title','Profil Saya')
@section('content')

<div class="row">
    <div class="col-lg-4 mb-4">
        <div class="card text-center">
            <div class="card-body p-4">
                <div class="mb-3">
                    @if(auth()->user()->isMahasiswa() && $data && $data->foto && $data->foto != 'default.png' && Storage::disk('public')->exists($data->foto))
                        <img src="{{ asset('storage/' . $data->foto) }}" class="rounded-circle" width="130" height="130" style="object-fit:cover; border:4px solid #4361ee; box-shadow:0 4px 15px rgba(67,97,238,0.3);">
                    @else
                        <div style="width:130px;height:130px;background:linear-gradient(135deg,{{ auth()->user()->isAdmin() ? '#e71d36,#c1121f' : (auth()->user()->isDosen() ? '#ff9f1c,#e85d04' : '#4361ee,#3a56d4') }});border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:3rem;font-weight:700;border:4px solid #fff;box-shadow:0 4px 15px rgba(0,0,0,0.2);">
                            {{ strtoupper(substr($data->nama_lengkap ?? auth()->user()->username,0,1)) }}
                        </div>
                    @endif
                </div>
                <h5 class="fw-bold mb-1">{{ $data->nama_lengkap ?? auth()->user()->username }}</h5>
                <p class="text-muted mb-2">{{ $data->email ?? auth()->user()->email ?? '-' }}</p>
                <span class="badge bg-{{ auth()->user()->role=='admin'?'danger':(auth()->user()->role=='dosen'?'warning':'primary') }} fs-6 px-3 py-2 rounded-pill">
                    {{ strtoupper(auth()->user()->role) }}
                </span>
                <div class="d-grid gap-2 mt-4">
                    <a href="{{ route('profil.edit') }}" class="btn btn-primary rounded-pill"><i class="bi bi-pencil-square"></i> Edit Profil</a>
                    <a href="{{ route('profil.password') }}" class="btn btn-outline-warning rounded-pill"><i class="bi bi-shield-lock"></i> Ubah Password</a>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card mb-4">
            <div class="card-header"><i class="bi bi-person-vcard me-2"></i>Informasi Akun</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Username</small><strong>{{ auth()->user()->username }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Email</small><strong>{{ auth()->user()->email ?? $data->email ?? '-' }}</strong></div>
                </div>
            </div>
        </div>

        @if(auth()->user()->isMahasiswa() && $data)
        <div class="card">
            <div class="card-header"><i class="bi bi-mortarboard me-2"></i>Data Mahasiswa</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">NIM</small><strong>{{ $data->nim }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Program Studi</small><strong>{{ $data->prodi->nama_prodi ?? '-' }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Fakultas</small><strong>{{ $data->prodi->fakultas ?? '-' }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Angkatan</small><strong>{{ $data->angkatan }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Jenis Kelamin</small><strong>{{ $data->jenis_kelamin=='L'?'Laki-laki':'Perempuan' }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Status</small><span class="badge bg-success">{{ ucfirst($data->status) }}</span></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">No HP</small><strong>{{ $data->no_hp ?? '-' }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">IPK</small><strong>{{ number_format($data->ipk,2) }}</strong></div>
                    <div class="col-12 mb-3"><small class="text-muted d-block">Alamat</small><strong>{{ $data->alamat ?? '-' }}</strong></div>
                </div>
            </div>
        </div>
        @endif

        @if(auth()->user()->isDosen() && $data)
        <div class="card">
            <div class="card-header"><i class="bi bi-person-badge me-2"></i>Data Dosen</div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">NIDN</small><strong>{{ $data->nidn }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">Prodi</small><strong>{{ $data->prodi->nama_prodi ?? '-' }}</strong></div>
                    <div class="col-md-6 mb-3"><small class="text-muted d-block">No HP</small><strong>{{ $data->no_hp ?? '-' }}</strong></div>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection