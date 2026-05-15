@extends('layouts.app')
@section('title','Transkrip')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 style="font-weight:700;">📜 Transkrip Sementara</h4>
    <button onclick="window.print()" class="btn btn-primary rounded-pill no-print"><i class="bi bi-printer"></i> Cetak</button>
</div>
<div class="row mb-3">
    <div class="col-md-4"><div class="stat-card" style="background:linear-gradient(135deg,#4361ee,#3a56d4);"><div class="stat-label">IPK</div><div class="stat-value">{{ number_format($ipk,2) }}</div></div></div>
    <div class="col-md-4"><div class="stat-card" style="background:linear-gradient(135deg,#2ec4b6,#1a936f);"><div class="stat-label">Total SKS</div><div class="stat-value">{{ $totalSKS }}</div></div></div>
    <div class="col-md-4"><div class="stat-card" style="background:linear-gradient(135deg,#ff9f1c,#e85d04);"><div class="stat-label">Predikat</div><div class="stat-value" style="font-size:1.2rem;">@if($ipk>=3.5)Cum Laude @elseif($ipk>=3.0)Sangat Memuaskan @elseif($ipk>=2.5)Memuaskan @else Cukup @endif</div></div></div>
</div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover"><thead><tr><th>MK</th><th class="text-center">SKS</th><th class="text-center">Nilai</th><th>Semester</th></tr></thead>
<tbody>@foreach($nilai as $n)<tr><td><strong>{{ $n->matakuliah->kode_mk }}</strong> - {{ $n->matakuliah->nama_mk }}</td><td class="text-center">{{ $n->matakuliah->sks }}</td><td class="text-center"><span class="badge bg-{{ in_array($n->nilai_huruf,['D','E'])?'danger':'success' }} fs-6">{{ $n->nilai_huruf }}</span></td><td>{{ $n->tahunAjaran->semester }} {{ $n->tahunAjaran->tahun }}</td></tr>@endforeach</tbody></table>
</div></div>
@endsection