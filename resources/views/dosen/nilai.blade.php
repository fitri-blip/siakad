@extends('layouts.app')
@section('title','Input Nilai')
@section('content')
<h4 style="font-weight:700;">📝 Input Nilai</h4>
<div class="card mt-3"><div class="card-body">
<form method="GET"><select name="mk_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih MK</option>@foreach($jadwal as $j)<option value="{{$j->mk_id}}" {{$mk_id==$j->mk_id?'selected':''}}>{{$j->matakuliah->kode_mk}} - {{$j->matakuliah->nama_mk}}</option>@endforeach</select></form>
</div></div>
@if($mk_id)
<div class="card mt-3"><div class="card-body p-0">
<table class="table table-hover"><thead><tr><th>NIM</th><th>Nama</th><th>Nilai</th><th>Aksi</th></tr></thead>
<tbody>
@php $krsList = App\Models\KRS::whereHas('jadwal',fn($q)=>$q->where('mk_id',$mk_id))->where('status','disetujui')->with('mahasiswa')->get(); @endphp
@foreach($krsList as $krs) @php $n=$nilai->where('mahasiswa_id',$krs->mahasiswa_id)->first(); @endphp
<tr><td>{{$krs->mahasiswa->nim}}</td><td>{{$krs->mahasiswa->nama_lengkap}}</td><td>{{$n->nilai_angka??'-'}} ({{$n->nilai_huruf??'-'}})</td>
<td><button class="btn btn-warning btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#modal" onclick="set('{{$krs->mahasiswa_id}}','{{$mk_id}}')">Input</button></td></tr>
@endforeach
</tbody></table>
</div></div>
@endif
<div class="modal fade" id="modal"><div class="modal-dialog modal-sm"><div class="modal-content">
<form method="POST" action="{{route('dosen.nilai.store')}}">@csrf<input type="hidden" name="mahasiswa_id" id="mhsId"><input type="hidden" name="mk_id" id="mkId">
<div class="modal-header"><h6>Input Nilai</h6></div><div class="modal-body"><input type="number" name="nilai_angka" class="form-control" min="0" max="100" required></div>
<div class="modal-footer"><button class="btn btn-primary btn-sm rounded-pill">Simpan</button></div></form>
</div></div></div>
<script>function set(a,b){document.getElementById('mhsId').value=a;document.getElementById('mkId').value=b;}</script>
@endsection