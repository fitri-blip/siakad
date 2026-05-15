@extends('layouts.app')
@section('title','Jadwal Ujian')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div><h4 style="font-weight:700;">📋 Jadwal Ujian</h4></div>
    <button class="btn btn-danger rounded-pill" data-bs-toggle="modal" data-bs-target="#modalUjian"><i class="bi bi-plus-lg"></i> Tambah Ujian</button>
</div>

<div class="card"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>Tipe</th><th>MK</th><th>Tanggal</th><th>Jam</th><th>Ruangan</th><th>Pengawas</th><th class="text-center">Aksi</th></tr></thead>
    <tbody>
        @forelse($ujian as $u)
        <tr>
            <td><span class="badge fs-6 bg-{{$u->tipe=='UTS'?'warning':'danger'}}">{{$u->tipe}}</span></td>
            <td><span class="badge bg-primary">{{$u->jadwal->matakuliah->kode_mk}}</span> {{$u->jadwal->matakuliah->nama_mk}}</td>
            <td>{{date('d M Y',strtotime($u->tanggal))}}</td>
            <td>{{$u->jam_mulai}}-{{$u->jam_selesai}}</td>
            <td>{{$u->ruangan->nama_ruangan??'-'}}</td>
            <td>{{$u->pengawas??'-'}}</td>
            <td class="text-center"><form action="{{route('admin.ujian.destroy',$u->id)}}" method="POST" onsubmit="return confirm('Hapus?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm rounded-pill"><i class="bi bi-trash"></i></button></form></td>
        </tr>
        @empty
        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada jadwal ujian.</td></tr>
        @endforelse
    </tbody>
</table>
</div></div>

<!-- Modal -->
<div class="modal fade" id="modalUjian"><div class="modal-dialog modal-lg"><div class="modal-content">
<div class="modal-header" style="background:linear-gradient(135deg,#e71d36,#c1121f);color:#fff;"><h5>Tambah Ujian</h5><button class="btn-close btn-close-white" data-bs-dismiss="modal"></button></div>
<form method="POST" action="{{route('admin.ujian.store')}}">@csrf
<div class="modal-body"><div class="row">
    <div class="col-md-6 mb-3"><label>Jadwal Kuliah</label><select name="jadwal_id" class="form-select" required>@foreach($jadwal as $j)<option value="{{$j->id}}">{{$j->matakuliah->kode_mk}} - {{$j->matakuliah->nama_mk}}</option>@endforeach</select></div>
    <div class="col-md-3 mb-3"><label>Tipe</label><select name="tipe" class="form-select"><option>UTS</option><option>UAS</option></select></div>
    <div class="col-md-3 mb-3"><label>Tanggal</label><input type="date" name="tanggal" class="form-control" required></div>
    <div class="col-md-3 mb-3"><label>Jam Mulai</label><input type="time" name="jam_mulai" class="form-control" required></div>
    <div class="col-md-3 mb-3"><label>Jam Selesai</label><input type="time" name="jam_selesai" class="form-control" required></div>
    <div class="col-md-3 mb-3"><label>Ruangan</label><select name="ruangan_id" class="form-select">@foreach($ruangan as $r)<option value="{{$r->id}}">{{$r->nama_ruangan}}</option>@endforeach</select></div>
    <div class="col-md-3 mb-3"><label>Pengawas</label><input name="pengawas" class="form-control"></div>
</div></div>
<div class="modal-footer"><button class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-danger rounded-pill">Simpan</button></div>
</form></div></div></div>
@endsection