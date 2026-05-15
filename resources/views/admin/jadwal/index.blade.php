@extends('layouts.app')
@section('title','Jadwal Kuliah')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 style="font-weight:700;">📅 Jadwal Kuliah</h4></div>
    <button class="btn btn-info rounded-pill text-white" data-bs-toggle="modal" data-bs-target="#modalJadwal"><i class="bi bi-plus-lg"></i> Tambah</button>
</div>

<div class="card"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>MK</th><th>Kelas</th><th>Dosen</th><th>Hari</th><th>Jam</th><th>Ruangan</th><th class="text-center">Kuota</th><th class="text-center">Aksi</th></tr></thead>
    <tbody>
        @forelse($jadwal as $j)
        <tr>
            <td><span class="badge bg-primary">{{$j->matakuliah->kode_mk}}</span> {{$j->matakuliah->nama_mk}}</td>
            <td>{{$j->kelas}}</td><td>{{$j->dosen->nama_lengkap??'-'}}</td>
            <td><span class="badge bg-{{ ['Senin'=>'primary','Selasa'=>'info','Rabu'=>'success','Kamis'=>'warning','Jumat'=>'danger','Sabtu'=>'dark'][$j->hari]??'secondary' }}">{{$j->hari}}</span></td>
            <td>{{$j->jam_mulai}}-{{$j->jam_selesai}}</td><td>{{$j->ruangan->nama_ruangan??'-'}}</td>
            <td class="text-center"><span class="badge bg-success">{{$j->terisi_count??0}}/{{$j->kuota}}</span></td>
            <td class="text-center"><form action="{{route('admin.jadwal.destroy',$j->id)}}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button></form></td>
        </tr>
        @empty
        <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada jadwal.</td></tr>
        @endforelse
    </tbody>
</table>
</div></div>

<!-- Modal -->
<div class="modal fade" id="modalJadwal"><div class="modal-dialog modal-lg"><div class="modal-content">
<div class="modal-header" style="background:linear-gradient(135deg,#4cc9f0,#0096c7);color:#fff;"><h5>Tambah Jadwal</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<form method="POST" action="{{route('admin.jadwal.store')}}">@csrf
<div class="modal-body"><div class="row">
    <div class="col-md-6 mb-3"><label>MK</label><select name="mk_id" class="form-select" required>@foreach($matakuliah as $m)<option value="{{$m->id}}">{{$m->kode_mk}} - {{$m->nama_mk}}</option>@endforeach</select></div>
    <div class="col-md-6 mb-3"><label>Dosen</label><select name="dosen_id" class="form-select" required>@foreach($dosen as $d)<option value="{{$d->id}}">{{$d->nama_lengkap}}</option>@endforeach</select></div>
    <div class="col-md-4 mb-3"><label>Ruangan</label><select name="ruangan_id" class="form-select" required>@foreach($ruangan as $r)<option value="{{$r->id}}">{{$r->nama_ruangan}}</option>@endforeach</select></div>
    <div class="col-md-2 mb-3"><label>Kelas</label><input name="kelas" class="form-control" value="A"></div>
    <div class="col-md-2 mb-3"><label>Kuota</label><input type="number" name="kuota" class="form-control" value="40"></div>
    <div class="col-md-4 mb-3"><label>TA</label><select name="tahun_ajaran_id" class="form-select" required>@foreach($tahunAjaran as $ta)<option value="{{$ta->id}}">{{$ta->tahun}}</option>@endforeach</select></div>
    <div class="col-md-4 mb-3"><label>Hari</label><select name="hari" class="form-select"><option>Senin</option><option>Selasa</option><option>Rabu</option><option>Kamis</option><option>Jumat</option><option>Sabtu</option></select></div>
    <div class="col-md-4 mb-3"><label>Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
    <div class="col-md-4 mb-3"><label>Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
</div></div>
<div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-info rounded-pill text-white">Simpan</button></div>
</form></div></div></div>
@endsection