@extends('layouts.app')
@section('title','Daftar Mahasiswa')
@section('content')
<h4 style="font-weight:700;">👥 Daftar Mahasiswa</h4>
<div class="card mt-3"><div class="card-body">
<form method="GET"><select name="mk_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih MK</option>@foreach($jadwal as $j)<option value="{{$j->mk_id}}" {{$mk_id==$j->mk_id?'selected':''}}>{{$j->matakuliah->kode_mk}} - {{$j->matakuliah->nama_mk}}</option>@endforeach</select></form>
</div></div>
@if($mk_id && $mahasiswa->count()>0)
<div class="card mt-3"><div class="card-body p-0">
<table class="table table-hover"><thead><tr><th>No</th><th>NIM</th><th>Nama</th><th>Prodi</th></tr></thead>
<tbody>@foreach($mahasiswa as $m)<tr><td>{{$loop->iteration}}</td><td>{{$m->nim}}</td><td>{{$m->nama_lengkap}}</td><td>{{$m->prodi->nama_prodi??'-'}}</td></tr>@endforeach</tbody></table>
</div></div>
@endif
@endsection