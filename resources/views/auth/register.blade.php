<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - SIAKAD+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { min-height: 100vh; background: linear-gradient(135deg, #0f1a0f, #1a2e1a); display: flex; align-items: center; justify-content: center; padding: 20px; }
        .card { border-radius: 24px; width: 100%; max-width: 600px; box-shadow: 0 25px 60px rgba(0,0,0,0.3); border: none; overflow: hidden; }
        .card-header { background: linear-gradient(135deg, #2ec4b6, #1a936f); color: #fff; text-align: center; padding: 30px; }
        .card-body { padding: 30px; background: #fff; }
        .btn-success { background: linear-gradient(135deg, #2ec4b6, #1a936f); border: none; padding: 14px; font-weight: 600; border-radius: 12px; width: 100%; color:#fff; }
        .btn-success:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(46,196,182,0.4); }
        .form-control, .form-select { border-radius: 10px; padding: 10px 14px; border: 2px solid #e2e8f0; }
        .form-control:focus, .form-select:focus { border-color: #2ec4b6; box-shadow: none; }
        .role-card { border: 2px solid #e2e8f0; border-radius: 16px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.3s; }
        .role-card:hover { border-color: #2ec4b6; background: #f0fdf4; }
        .role-card.active { border-color: #2ec4b6; background: #ecfdf5; }
        .role-card i { font-size: 2rem; margin-bottom: 8px; }
        .alert ul { margin-bottom: 0; padding-left: 20px; }
    </style>
</head>
<body>
<div class="card">
    <div class="card-header">
        <i class="bi bi-person-plus-fill" style="font-size:2.5rem;"></i>
        <h4 class="mt-2">Registrasi Akun</h4>
        <p class="mb-0 small opacity-75">Daftar sebagai Mahasiswa atau Dosen</p>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{$e}}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('register') }}">
            @csrf
            
            {{-- Pilih Role --}}
            <label class="form-label fw-semibold mb-3">Daftar Sebagai</label>
            <div class="row mb-4">
                <div class="col-6">
                    <div class="role-card active" id="cardMhs" onclick="pilihRole('mahasiswa')">
                        <input type="radio" name="role" value="mahasiswa" id="roleMhs" checked hidden>
                        <i class="bi bi-mortarboard-fill text-primary"></i>
                        <h6 class="mb-0">Mahasiswa</h6>
                    </div>
                </div>
                <div class="col-6">
                    <div class="role-card" id="cardDosen" onclick="pilihRole('dosen')">
                        <input type="radio" name="role" value="dosen" id="roleDosen" hidden>
                        <i class="bi bi-person-badge-fill text-warning"></i>
                        <h6 class="mb-0">Dosen</h6>
                    </div>
                </div>
            </div>

            {{-- Data Akun --}}
            <div class="row">
                <div class="col-md-6 mb-3"><label class="fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{old('email')}}" required></div>
                <div class="col-md-6 mb-3"><label class="fw-semibold">Username</label><input type="text" name="username" class="form-control" value="{{old('username')}}" required></div>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="fw-semibold">Password</label><input type="password" name="password" class="form-control" required></div>
                <div class="col-md-6 mb-3"><label class="fw-semibold">Konfirmasi</label><input type="password" name="password_confirmation" class="form-control" required></div>
            </div>
            <div class="mb-3"><label class="fw-semibold">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="{{old('nama_lengkap')}}" required></div>
            <div class="row">
                <div class="col-md-6 mb-3"><label class="fw-semibold">Program Studi</label><select name="prodi_id" class="form-select" required><option value="">Pilih</option>@foreach($prodi as $p)<option value="{{$p->id}}" {{old('prodi_id')==$p->id?'selected':''}}>{{$p->nama_prodi}} ({{$p->jenjang}})</option>@endforeach</select></div>
                <div class="col-md-3 mb-3"><label class="fw-semibold">JK</label><select name="jenis_kelamin" class="form-select"><option value="L">L</option><option value="P">P</option></select></div>
                <div class="col-md-3 mb-3"><label class="fw-semibold">No HP</label><input type="text" name="no_hp" class="form-control" value="{{old('no_hp')}}"></div>
            </div>

            {{-- Field Mahasiswa --}}
            <div id="formMhs">
                <div class="row">
                    <div class="col-md-6 mb-3"><label class="fw-semibold">NIM <span class="text-danger">*</span></label><input type="text" name="nim" id="nim" class="form-control" value="{{old('nim')}}" placeholder="Masukkan NIM"></div>
                    <div class="col-md-6 mb-3"><label class="fw-semibold">Angkatan <span class="text-danger">*</span></label><input type="number" name="angkatan" id="angkatan" class="form-control" value="{{old('angkatan', date('Y'))}}"></div>
                </div>
            </div>

            {{-- Field Dosen --}}
            <div id="formDosen" style="display:none;">
                <div class="mb-3"><label class="fw-semibold">NIDN <span class="text-danger">*</span></label><input type="text" name="nidn" id="nidn" class="form-control" value="{{old('nidn')}}" placeholder="Nomor Induk Dosen Nasional"></div>
            </div>

            <button type="submit" class="btn btn-success mt-2"><i class="bi bi-person-check me-2"></i>Daftar Sekarang</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('login') }}" class="text-decoration-none">Sudah punya akun? Login</a></div>
    </div>
</div>

<script>
function pilihRole(role) {
    document.getElementById('cardMhs').classList.toggle('active', role==='mahasiswa');
    document.getElementById('cardDosen').classList.toggle('active', role==='dosen');
    document.getElementById('formMhs').style.display = role==='mahasiswa' ? 'block' : 'none';
    document.getElementById('formDosen').style.display = role==='dosen' ? 'block' : 'none';
    document.getElementById('roleMhs').checked = (role==='mahasiswa');
    document.getElementById('roleDosen').checked = (role==='dosen');
    
    // Required fields
    document.getElementById('nim').required = (role==='mahasiswa');
    document.getElementById('angkatan').required = (role==='mahasiswa');
    document.getElementById('nidn').required = (role==='dosen');
}

// Default
pilihRole('{{ old('role', 'mahasiswa') }}');
</script>
</body>
</html>