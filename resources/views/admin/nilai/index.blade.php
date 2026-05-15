@extends('layouts.app')
@section('title','Kelola Nilai')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="font-weight:700;">📝 Kelola Nilai</h4>
        <p class="text-muted mb-0">Input dan manajemen nilai mahasiswa</p>
    </div>
    <button class="btn btn-warning rounded-pill" data-bs-toggle="modal" data-bs-target="#modalNilai">
        <i class="bi bi-plus-lg"></i> Input Nilai
    </button>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Mahasiswa</label>
                <select name="mhs" class="form-select">
                    <option value="">Semua</option>
                    @foreach($mahasiswa as $m)
                    <option value="{{ $m->id }}" {{ request('mhs')==$m->id?'selected':'' }}>{{ $m->nim }} - {{ $m->nama_lengkap }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Mata Kuliah</label>
                <select name="mk" class="form-select">
                    <option value="">Semua</option>
                    @foreach($matakuliah as $m)
                    <option value="{{ $m->id }}" {{ request('mk')==$m->id?'selected':'' }}>{{ $m->kode_mk }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-semibold small">Tahun Ajaran</label>
                <select name="ta" class="form-select">
                    <option value="">Semua</option>
                    @foreach($tahunAjaran as $t)
                    <option value="{{ $t->id }}" {{ request('ta')==$t->id?'selected':'' }}>{{ $t->tahun }} - {{ $t->semester }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button class="btn btn-primary rounded-pill w-100"><i class="bi bi-funnel"></i> Filter</button>
            </div>
        </form>
    </div>
</div>

<!-- Tabel -->
<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Mahasiswa</th>
                    <th>Mata Kuliah</th>
                    <th class="text-center">Nilai Angka</th>
                    <th class="text-center">Huruf</th>
                    <th class="text-center">Bobot</th>
                    <th>Tahun Ajaran</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($nilai as $n)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        <strong>{{ $n->mahasiswa->nim }}</strong><br>
                        <small class="text-muted">{{ $n->mahasiswa->nama_lengkap }}</small>
                    </td>
                    <td>
                        <span class="badge bg-primary">{{ $n->matakuliah->kode_mk }}</span>
                        {{ $n->matakuliah->nama_mk }}
                    </td>
                    <td class="text-center fw-bold">{{ number_format($n->nilai_angka, 2) }}</td>
                    <td class="text-center">
                        <span class="badge fs-6 {{ in_array($n->nilai_huruf, ['D','E']) ? 'bg-danger' : 'bg-success' }}">
                            {{ $n->nilai_huruf }}
                        </span>
                    </td>
                    <td class="text-center">{{ number_format($n->bobot, 1) }}</td>
                    <td>{{ $n->tahunAjaran->tahun }} {{ $n->tahunAjaran->semester }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.nilai.destroy', $n->id) }}" method="POST" onsubmit="return confirm('Hapus nilai ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center py-4 text-muted">
                        <i class="bi bi-inbox" style="font-size:2rem;"></i>
                        <p class="mt-2">Belum ada data nilai.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Input Nilai -->
<div class="modal fade" id="modalNilai">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);color:#fff;">
                <h5 class="modal-title"><i class="bi bi-pencil-square me-2"></i>Input Nilai</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.nilai.store') }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mahasiswa <span class="text-danger">*</span></label>
                        <select name="mahasiswa_id" class="form-select" required>
                            <option value="">Pilih Mahasiswa</option>
                            @foreach($mahasiswa as $m)
                            <option value="{{ $m->id }}">{{ $m->nim }} - {{ $m->nama_lengkap }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Mata Kuliah <span class="text-danger">*</span></label>
                        <select name="mk_id" class="form-select" required>
                            <option value="">Pilih MK</option>
                            @foreach($matakuliah as $m)
                            <option value="{{ $m->id }}">{{ $m->kode_mk }} - {{ $m->nama_mk }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tahun Ajaran <span class="text-danger">*</span></label>
                        <select name="tahun_ajaran_id" class="form-select" required>
                            <option value="">Pilih TA</option>
                            @foreach($tahunAjaran as $t)
                            <option value="{{ $t->id }}">{{ $t->tahun }} - {{ $t->semester }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nilai Angka (0-100) <span class="text-danger">*</span></label>
                        <input type="number" name="nilai_angka" class="form-control form-control-lg" min="0" max="100" step="0.01" placeholder="Masukkan nilai" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning rounded-pill"><i class="bi bi-save"></i> Simpan Nilai</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection