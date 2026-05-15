@extends('layouts.app')
@section('title','Kelola Dosen')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4 style="font-weight:700;">👨‍🏫 Kelola Dosen</h4><button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modal">+ Tambah</button></div>
<div class="card"><div class="card-body p-0"><table class="table table-hover"><thead><tr><th>NIDN</th><th>Nama</th><th>Prodi</th><th>Username</th><th>Aksi</th></tr></thead>
<tbody>@foreach($dosen as $d)<tr><td>{{$d->nidn}}</td><td>{{$d->nama_lengkap}}</td><td>{{$d->prodi->nama_prodi??'-'}}</td><td>{{$d->user->username??'-'}}</td>
<td><form action="{{route('admin.dosen.destroy',$d->id)}}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@endforeach</tbody></table></div></div>

<div class="modal fade" id="modal"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="{{route('admin.dosen.store')}}">@csrf
<div class="modal-header"><h5>Tambah Dosen</h5></div><div class="modal-body">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap" required>
<input type="text" name="nidn" class="form-control mb-2" placeholder="NIDN" required>
<select name="prodi_id" class="form-select" required>@foreach($prodi as $p)<option value="{{$p->id}}">{{$p->nama_prodi}}</option>@endforeach</select>
</div><div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div></form></div></div></div>
@endsection