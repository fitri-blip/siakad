@extends('layouts.app')
@section('title','Absensi')
@section('content')
<h4 style="font-weight:700;">📋 Absensi</h4>
<div class="card mt-3"><div class="card-body">
<form method="GET" class="row g-3">
<div class="col-md-4"><select name="jadwal_id" class="form-select" onchange="this.form.submit()"><option value="">Pilih MK</option>@foreach($jadwal as $j)<option value="{{$j->id}}" {{$jadwal_id==$j->id?'selected':''}}>{{$j->matakuliah->kode_mk}} - {{$j->matakuliah->nama_mk}}</option>@endforeach</select></div>
<div class="col-md-3"><input type="date" name="tanggal" class="form-control" value="{{$tanggal}}" onchange="this.form.submit()"></div>
</form></div></div>
@if($jadwal_id && $mahasiswa->count()>0)
<div class="card mt-3"><div class="card-body p-0">
<form method="POST" action="{{route('dosen.absensi.store')}}">@csrf
<input type="hidden" name="jadwal_id" value="{{$jadwal_id}}"><input type="hidden" name="tanggal" value="{{$tanggal}}">
<table class="table table-hover"><thead><tr><th>NIM</th><th>Nama</th><th>Status</th><th>Ket</th></tr></thead>
<tbody>@foreach($mahasiswa as $m) @php $absen=$absensi[$m->id]??null; @endphp
<tr><td>{{$m->nim}}</td><td>{{$m->nama_lengkap}}</td>
<td><select name="status[{{$m->id}}]" class="form-select form-select-sm"><option value="hadir" {{optional($absen)->status=='hadir'?'selected':''}}>Hadir</option><option value="izin" {{optional($absen)->status=='izin'?'selected':''}}>Izin</option><option value="sakit" {{optional($absen)->status=='sakit'?'selected':''}}>Sakit</option><option value="alpha" {{optional($absen)->status=='alpha'?'selected':''}}>Alpha</option></select></td>
<td><input type="text" name="keterangan[{{$m->id}}]" class="form-control form-control-sm" value="{{optional($absen)->keterangan}}"></td></tr>@endforeach</tbody></table>
<button type="submit" class="btn btn-primary m-3 rounded-pill">Simpan</button></form></div></div>
@endif
@endsection