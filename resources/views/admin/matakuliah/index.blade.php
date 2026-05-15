@extends('layouts.app')
@section('title','Mata Kuliah')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 style="font-weight:700;">📚 Mata Kuliah</h4>
        <p class="text-muted mb-0">{{ $matakuliah->count() }} Mata Kuliah</p>
    </div>
    <button class="btn btn-success rounded-pill" data-bs-toggle="modal" data-bs-target="#modalMK" onclick="resetForm()">
        <i class="bi bi-plus-lg"></i> Tambah MK
    </button>
</div>

<div class="card">
    <div class="card-body p-0">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode MK</th>
                    <th>Nama Mata Kuliah</th>
                    <th class="text-center">SKS</th>
                    <th class="text-center">Semester</th>
                    <th>Jenis</th>
                    <th>Prodi</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($matakuliah as $mk)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><span class="badge bg-primary">{{ $mk->kode_mk }}</span></td>
                    <td><strong>{{ $mk->nama_mk }}</strong></td>
                    <td class="text-center"><span class="badge bg-info">{{ $mk->sks }}</span></td>
                    <td class="text-center">{{ $mk->semester }}</td>
                    <td>
                        <span class="badge bg-{{ $mk->jenis=='wajib'?'primary':'warning' }}">
                            {{ $mk->jenis }}
                        </span>
                    </td>
                    <td>{{ $mk->prodi->nama_prodi ?? '-' }}</td>
                    <td class="text-center">
                        <button class="btn btn-warning btn-sm" onclick="editMK({{ $mk->id }})" data-bs-toggle="modal" data-bs-target="#modalMK">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('admin.matakuliah.destroy', $mk->id) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus MK ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada mata kuliah.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="modalMK">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header" style="background:linear-gradient(135deg,#2ec4b6,#1a936f);color:#fff;">
                <h5 id="modalTitle"><i class="bi bi-book me-2"></i>Tambah Mata Kuliah</h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form id="formMK" method="POST" action="{{ route('admin.matakuliah.store') }}">
                @csrf
                <input type="hidden" name="_method" id="method" value="POST">
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label class="fw-semibold">Kode MK</label>
                            <input type="text" name="kode_mk" id="kode_mk" class="form-control" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-semibold">SKS</label>
                            <input type="number" name="sks" id="sks" class="form-control" min="1" max="6" value="3" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="fw-semibold">Semester</label>
                            <input type="number" name="semester" id="semester" class="form-control" min="1" max="8" value="1" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="fw-semibold">Nama Mata Kuliah</label>
                        <input type="text" name="nama_mk" id="nama_mk" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Jenis</label>
                            <select name="jenis" id="jenis" class="form-select">
                                <option value="wajib">Wajib</option>
                                <option value="pilihan">Pilihan</option>
                            </select>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="fw-semibold">Program Studi</label>
                            <select name="prodi_id" id="prodi_id" class="form-select">
                                @foreach($prodi as $p)
                                <option value="{{ $p->id }}">{{ $p->nama_prodi }} ({{ $p->jenjang }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function resetForm() {
    document.getElementById('formMK').action = "{{ route('admin.matakuliah.store') }}";
    document.getElementById('method').value = 'POST';
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-book me-2"></i>Tambah Mata Kuliah';
    document.getElementById('kode_mk').value = '';
    document.getElementById('nama_mk').value = '';
    document.getElementById('sks').value = '3';
    document.getElementById('semester').value = '1';
    document.getElementById('jenis').value = 'wajib';
}

function editMK(id) {
    fetch("{{ url('admin/matakuliah') }}/" + id + "/json")
        .then(r => r.json())
        .then(d => {
            document.getElementById('formMK').action = "{{ url('admin/matakuliah') }}/" + id;
            document.getElementById('method').value = 'PUT';
            document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil me-2"></i>Edit Mata Kuliah';
            document.getElementById('kode_mk').value = d.kode_mk;
            document.getElementById('nama_mk').value = d.nama_mk;
            document.getElementById('sks').value = d.sks;
            document.getElementById('semester').value = d.semester;
            document.getElementById('jenis').value = d.jenis;
            document.getElementById('prodi_id').value = d.prodi_id;
        });
}
</script>
@endsection