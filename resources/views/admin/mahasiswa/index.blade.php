@extends('layouts.app')
@section('title','Kelola Mahasiswa')
@section('content')
<div class="d-flex justify-content-between mb-3"><h4 style="font-weight:700;">👨‍🎓 Kelola Mahasiswa</h4><button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#modal">+ Tambah</button></div>
<div class="card"><div class="card-body p-0"><table class="table table-hover"><thead><tr><th>NIM</th><th>Nama</th><th>Prodi</th><th>Angkatan</th><th>Aksi</th></tr></thead>
<tbody>@foreach($mahasiswa as $m)<tr><td>{{$m->nim}}</td><td>{{$m->nama_lengkap}}</td><td>{{$m->prodi->nama_prodi??'-'}}</td><td>{{$m->angkatan}}</td>
<td><form action="{{route('admin.mahasiswa.destroy',$m->id)}}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm">Hapus</button></form></td></tr>@endforeach</tbody></table></div></div>

<div class="modal fade" id="modal"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="{{route('admin.mahasiswa.store')}}">@csrf
<div class="modal-header"><h5>Tambah Mahasiswa</h5></div><div class="modal-body">
<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>
<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>
<input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap" required>
<input type="text" name="nim" class="form-control mb-2" placeholder="NIM" required>
<select name="prodi_id" class="form-select mb-2" required>@foreach($prodi as $p)<option value="{{$p->id}}">{{$p->nama_prodi}}</option>@endforeach</select>
<input type="number" name="angkatan" class="form-control" placeholder="Angkatan" required>
</div><div class="modal-footer"><button type="submit" class="btn btn-primary">Simpan</button></div></form></div></div></div>
@endsection