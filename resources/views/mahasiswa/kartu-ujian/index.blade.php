@extends('layouts.app')
@section('title','Kartu Ujian')
@section('styles')
<style>
    @media print {
        .sidebar, .topbar, .no-print { display: none !important; }
        .main-content { margin-left: 0 !important; }
        .content-wrapper { padding: 0 !important; }
        body { background: #fff !important; font-size: 12px; }
        .card { box-shadow: none !important; border: 1px solid #000 !important; }
        .table { font-size: 11px; }
        .table td, .table th { padding: 6px 8px !important; }
    }
    .kartu-table { font-size: 13px; }
    .kartu-table td, .kartu-table th { padding: 8px 10px; vertical-align: middle; }
</style>
@endsection

@section('content')

<div class="no-print mb-3">
    <div class="d-flex justify-content-between align-items-center">
        <h4 style="font-weight:700;">🎫 Kartu Ujian</h4>
        <div>
            <a href="?tipe=UTS" class="btn btn-{{ $tipe=='UTS'?'warning':'outline-warning' }} btn-sm rounded-pill">UTS</a>
            <a href="?tipe=UAS" class="btn btn-{{ $tipe=='UAS'?'danger':'outline-danger' }} btn-sm rounded-pill">UAS</a>
            <button onclick="window.print()" class="btn btn-primary btn-sm rounded-pill ms-2"><i class="bi bi-printer"></i> Cetak</button>
        </div>
    </div>
</div>

@if(!$periode)
<div class="alert alert-warning text-center py-4">Tidak Ada Periode Aktif</div>
@else

<div class="card" style="max-width:700px;margin:0 auto;">
    <div class="card-body p-3">
        
        {{-- Header --}}
        <div class="text-center mb-3 pb-2 border-bottom">
            <h6 class="fw-bold mb-1">KARTU {{ strtoupper($tipe) }}</h6>
            <small class="text-muted">Semester {{ $periode->tahunAjaran->semester }} TA {{ $periode->tahunAjaran->tahun }}</small>
        </div>

        {{-- Data Mahasiswa --}}
        <table class="table table-bordered table-sm kartu-table mb-3">
            <tr>
                <td width="15%" class="bg-light"><strong>Nama</strong></td>
                <td width="35%">{{ $mhs->nama_lengkap }}</td>
                <td width="15%" class="bg-light"><strong>NIM</strong></td>
                <td width="35%">{{ $mhs->nim }}</td>
            </tr>
            <tr>
                <td class="bg-light"><strong>Prodi</strong></td>
                <td>{{ $mhs->prodi->nama_prodi ?? '-' }}</td>
                <td class="bg-light"><strong>Angkatan</strong></td>
                <td>{{ $mhs->angkatan }}</td>
            </tr>
        </table>

        {{-- Tabel MK --}}
        <table class="table table-bordered table-sm kartu-table mb-3">
            <thead class="table-dark">
                <tr>
                    <th class="text-center" width="5%">No</th>
                    <th width="15%">Kode MK</th>
                    <th>Nama MK</th>
                    <th class="text-center" width="8%">SKS</th>
                    <th width="25%">Dosen</th>
                </tr>
            </thead>
            <tbody>
                @php $totalSKS = 0; @endphp
                @forelse($krsList as $krs)
                @php $totalSKS += $krs->jadwal->matakuliah->sks; @endphp
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td><span class="badge bg-primary">{{ $krs->jadwal->matakuliah->kode_mk }}</span></td>
                    <td>{{ $krs->jadwal->matakuliah->nama_mk }}</td>
                    <td class="text-center">{{ $krs->jadwal->matakuliah->sks }}</td>
                    <td>{{ $krs->jadwal->dosen->nama_lengkap ?? '-' }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center py-3 text-muted">Belum mengambil MK.</td></tr>
                @endforelse
            </tbody>
            <tfoot class="table-secondary">
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total SKS</td>
                    <td class="text-center fw-bold">{{ $totalSKS }}</td>
                    <td></td>
                </tr>
            </tfoot>
        </table>

        {{-- Tanda Tangan --}}
        <div class="row mt-4 pt-2">
            <div class="col-6 text-center">
                <p class="mb-4"><small>Ketua Prodi</small></p>
                <p class="mb-0">_________________</p>
            </div>
            <div class="col-6 text-center">
                <p class="mb-4"><small>{{ date('d M Y') }}</small></p>
                <p class="mb-0">_________________</p>
                <p class="mb-0"><strong>{{ $mhs->nama_lengkap }}</strong></p>
                <small>NIM. {{ $mhs->nim }}</small>
            </div>
        </div>

    </div>
</div>
@endif
@endsection