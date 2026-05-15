@extends('layouts.app')
@section('title','Kelola Kelas')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4 style="font-weight:700;">📅 Kelola Kelas</h4><button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modal">+ Tambah</button></div>
<div class="card"><div class="card-body p-0"><table class="table table-hover"><thead><tr><th>MK</th><th>Dosen</th><th>Hari</th><th>Jam</th><th>Ruangan</th><th>Aksi</th></tr></thead>
<tbody>@foreach($jadwal as $j)<tr><td>{{$j->matakuliah->kode_mk}}</td><td>{{$j->dosen->nama_lengkap??'-'}}</td><td>{{$j->hari}}</td><td>{{$j->jam_mulai}}-{{$j->jam_selesai}}</td><td>{{$j->ruangan->nama_ruangan??'-'}}</td>
<td><form action="{{route('admin.kelas.destroy',$j->id)}}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@endforeach</tbody></table></div></div>

<div class="modal fade" id="modal"><div class="modal-dialog modal-lg"><div class="modal-content"><form method="POST" action="{{route('admin.kelas.store')}}">@csrf
<div class="modal-header"><h5>Tambah Kelas</h5></div><div class="modal-body"><div class="row">
<div class="col-md-6 mb-2"><select name="mk_id" class="form-select" required>@foreach($matakuliah as $m)<option value="{{$m->id}}">{{$m->kode_mk}}</option>@endforeach</select></div>
<div class="col-md-6 mb-2"><select name="dosen_id" class="form-select" required>@foreach($dosen as $d)<option value="{{$d->id}}">{{$d->nama_lengkap}}</option>@endforeach</select></div>
<div class="col-md-4 mb-2"><select name="ruangan_id" class="form-select" required>@foreach($ruangan as $r)<option value="{{$r->id}}">{{$r->nama_ruangan}}</option>@endforeach</select></div>
<div class="col-md-4 mb-2"><select name="tahun_ajaran_id" class="form-select" required>@foreach($tahunAjaran as $t)<option value="{{$t->id}}">{{$t->tahun}}</option>@endforeach</select></div>
<div class="col-md-2 mb-2"><input name="kuota" class="form-control" value="40" required></div>
<div class="col-md-2 mb-2"><input name="kelas" class="form-control" value="A"></div>
<div class="col-md-4 mb-2"><select name="hari" class="form-select"><option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option></select></div>
<div class="col-md-4 mb-2"><input type="time" name="jam_mulai" class="form-control" required></div>
<div class="col-md-4 mb-2"><input type="time" name="jam_selesai" class="form-control" required></div>
</div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div></form></div></div></div>
@endsection