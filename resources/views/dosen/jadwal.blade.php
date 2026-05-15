@extends('layouts.app')
@section('title','Jadwal Mengajar')
@section('content')
<h4 style="font-weight:700;">📅 Jadwal Mengajar</h4>
<div class="card mt-3"><div class="card-body p-0">
<table class="table table-hover">
    <thead><tr><th>MK</th><th>Kelas</th><th>Hari</th><th>Jam</th><th>Ruangan</th><th>TA</th></tr></thead>
    <tbody>
        @forelse($jadwal as $j)
        <tr>
            <td><strong>{{ $j->matakuliah->kode_mk }}</strong> - {{ $j->matakuliah->nama_mk }}</td>
            <td>{{ $j->kelas }}</td><td>{{ $j->hari }}</td>
            <td>{{ $j->jam_mulai }}-{{ $j->jam_selesai }}</td>
            <td>{{ $j->ruangan->nama_ruangan ?? '-' }}</td>
            <td>{{ $j->tahunAjaran->tahun ?? '-' }}</td>
        </tr>
        @empty
        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jadwal.</td></tr>
        @endforelse
    </tbody>
</table>
</div></div>
@endsection