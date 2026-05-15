@extends('layouts.app')
@section('title','KHS')
@section('content')
<h4 style="font-weight:700;">📊 Kartu Hasil Studi</h4>
<div class="card mb-3"><div class="card-body">
<form method="GET"><select name="ta_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih Semester</option>@foreach($semester as $s)<option value="{{$s->id}}" {{$ta_id==$s->id?'selected':''}}>{{$s->tahun}} - {{$s->semester}}</option>@endforeach</select></form>
</div></div>
@if($ta)
<div class="row mb-3"><div class="col-md-6"><div class="stat-card" style="background:linear-gradient(135deg,#4361ee,#3a56d4);"><div class="stat-label">IPS</div><div class="stat-value">{{ number_format($ips,2) }}</div></div></div></div>
<div class="card"><div class="card-body p-0">
<table class="table table-hover"><thead><tr><th>MK</th><th class="text-center">SKS</th><th class="text-center">Nilai</th><th class="text-center">Bobot</th></tr></thead>
<tbody>@foreach($nilai as $n)<tr><td><strong>{{ $n->matakuliah->kode_mk }}</strong> - {{ $n->matakuliah->nama_mk }}</td><td class="text-center">{{ $n->matakuliah->sks }}</td><td class="text-center"><span class="badge bg-{{ in_array($n->nilai_huruf,['D','E'])?'danger':'success' }} fs-6">{{ $n->nilai_huruf }}</span><br><small>{{ $n->nilai_angka }}</small></td><td class="text-center">{{ $n->bobot }}</td></tr>@endforeach</tbody></table>
</div></div>
@endif
@endsection