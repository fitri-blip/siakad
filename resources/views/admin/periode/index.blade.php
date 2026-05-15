@extends('layouts.app')
@section('title','Periode KRS')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="font-weight:700;">📅 Periode KRS</h4>
        <p class="text-muted mb-0">Kelola periode pengisian KRS</p>
    </div>
    <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalPeriode">
        <i class="bi bi-plus-lg"></i> Tambah Periode
    </button>
</div>

<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#4361ee,#3a56d4);">
            <div class="stat-icon"><i class="bi bi-calendar3"></i></div>
            <div class="stat-label">Total Periode</div>
            <div class="stat-value">{{ $periode->count() }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card" style="background:linear-gradient(135deg,#2ec4b6,#1a936f);">
            <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
            <div class="stat-label">Periode Aktif</div>
            <div class="stat-value">{{ $periode->where('status','aktif')->count() }}</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Periode</th>
                    <th>Tahun Ajaran</th>
                    <th>Mulai</th>
                    <th>Selesai</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($periode as $p)
                <tr>
                    <td><strong>{{ $p->nama_periode }}</strong></td>
                    <td>{{ $p->tahunAjaran->tahun }} - {{ $p->tahunAjaran->semester }}</td>
                    <td>{{ $p->tgl_mulai }}</td>
                    <td>{{ $p->tgl_selesai }}</td>
                    <td>
                        <span class="badge bg-{{ $p->status=='aktif'?'success':'secondary' }}">{{ ucfirst($p->status) }}</span>
                    </td>
                    <td class="text-center">
                        @if($p->status!='aktif')
                        <a href="{{ route('admin.periode.toggle',[$p->id,'aktifkan']) }}" class="btn btn-success btn-sm rounded-pill">Aktifkan</a>
                        @else
                        <a href="{{ route('admin.periode.toggle',[$p->id,'tutup']) }}" class="btn btn-warning btn-sm rounded-pill">Tutup</a>
                        @endif
                        <form action="{{ route('admin.periode.destroy',$p->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada periode KRS.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalPeriode">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#4361ee,#3a56d4);color:#fff;">
                <h5><i class="bi bi-calendar-plus me-2"></i>Form Periode</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.periode.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3"><label class="fw-semibold">Nama Periode</label><input type="text" name="nama_periode" class="form-control" required></div>
                    <div class="mb-3"><label class="fw-semibold">Tahun Ajaran</label><select name="tahun_ajaran_id" class="form-select" required><option value="">Pilih</option>@foreach($tahunAjaran as $ta)<option value="{{$ta->id}}">{{$ta->tahun}} - {{$ta->semester}}</option>@endforeach</select></div>
                    <div class="mb-3"><label class="fw-semibold">Tanggal Mulai</label><input type="date" name="tgl_mulai" class="form-control" required></div>
                    <div class="mb-3"><label class="fw-semibold">Tanggal Selesai</label><input type="date" name="tgl_selesai" class="form-control" required></div>
                </div>
                <div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary rounded-pill">Simpan</button></div>
            </form>
        </div>
    </div>
</div>
@endsection