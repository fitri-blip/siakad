@extends('layouts.app')
@section('title','Edit Profil')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header"><i class="bi bi-pencil-square me-2"></i>Edit Profil</div>
            <div class="card-body">
                <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                    @csrf @method('PUT')

                    @if(auth()->user()->isMahasiswa())
                    {{-- Upload Foto --}}
                    @php
                        $profileImage = ($data && !empty($data->foto) && $data->foto != 'default.png' && Storage::disk('public')->exists($data->foto))
                            ? Storage::disk('public')->url($data->foto)
                            : null;
                    @endphp
                    <div class="text-center mb-4">
                        <div class="mb-3">
                            <img id="preview" 
                                 src="{{ $profileImage ?? '' }}" 
                                 class="rounded-circle {{ $profileImage ? '' : 'd-none' }}" 
                                 width="120" 
                                 height="120" 
                                 style="object-fit:cover; border:4px solid #4361ee;"
                                 alt="Foto Profil">
                            
                            <div id="previewAvatar" 
                                 class="{{ $profileImage ? 'd-none' : '' }}" 
                                 style="width:120px;height:120px;background:linear-gradient(135deg,#4361ee,#3a56d4);border-radius:50%;display:inline-flex;align-items:center;justify-content:center;color:#fff;font-size:2.5rem;font-weight:700;">
                                {{ strtoupper(substr($data->nama_lengkap ?? auth()->user()->username,0,1)) }}
                            </div>
                        </div>
                        
                        <label class="btn btn-outline-primary rounded-pill">
                            <i class="bi bi-camera"></i> Pilih Foto
                            <input type="file" name="foto" id="fotoInput" accept="image/*" style="display:none" onchange="previewImage(this)">
                        </label>
                        <small class="text-muted d-block mt-1">JPG/PNG, maks 2MB</small>
                    </div>
                    <hr>
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $data->nama_lengkap ?? '') }}" required></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $data->email ?? auth()->user()->email ?? '') }}"></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Tempat Lahir</label><input type="text" name="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $data->tempat_lahir ?? '') }}"></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Tanggal Lahir</label><input type="date" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $data->tanggal_lahir ?? '') }}"></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">No HP</label><input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $data->no_hp ?? '') }}"></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Jenis Kelamin</label><select name="jenis_kelamin" class="form-select"><option value="L" {{ (old('jenis_kelamin', $data->jenis_kelamin ?? '')=='L')?'selected':'' }}>Laki-laki</option><option value="P" {{ (old('jenis_kelamin', $data->jenis_kelamin ?? '')=='P')?'selected':'' }}>Perempuan</option></select></div>
                        <div class="col-12 mb-3"><label class="fw-semibold">Alamat</label><textarea name="alamat" class="form-control" rows="3">{{ old('alamat', $data->alamat ?? '') }}</textarea></div>
                    </div>
                    @elseif(auth()->user()->isDosen())
                    <div class="row">
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Nama Lengkap</label><input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap', $data->nama_lengkap ?? '') }}" required></div>
                        <div class="col-md-6 mb-3"><label class="fw-semibold">Email</label><input type="email" name="email" class="form-control" value="{{ old('email', $data->email ?? auth()->user()->email ?? '') }}"></div>
                        <div class="col-md-4 mb-3"><label class="fw-semibold">Gelar Depan</label><input type="text" name="gelar_depan" class="form-control" value="{{ old('gelar_depan', $data->gelar_depan ?? '') }}"></div>
                        <div class="col-md-4 mb-3"><label class="fw-semibold">Gelar Belakang</label><input type="text" name="gelar_belakang" class="form-control" value="{{ old('gelar_belakang', $data->gelar_belakang ?? '') }}"></div>
                        <div class="col-md-4 mb-3"><label class="fw-semibold">No HP</label><input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $data->no_hp ?? '') }}"></div>
                    </div>
                    @endif

                    <div class="d-flex gap-2 mt-3">
                        <button type="submit" class="btn btn-primary rounded-pill"><i class="bi bi-save"></i> Simpan</button>
                        <a href="{{ route('profil.show') }}" class="btn btn-secondary rounded-pill">Batal</a>
                    </div>
                </form>p
            </div>
        </div>
    </div>
</div>

<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var preview = document.getElementById('preview');
            var avatar = document.getElementById('previewAvatar');
            
            if (preview) {
                // Jika elemen preview sudah ada (foto profil sudah diupload sebelumnya)
                preview.src = e.target.result;
                preview.classList.remove('d-none');
            } else {
                // Jika belum ada elemen preview, buat baru
                var newPreview = document.createElement('img');
                newPreview.id = 'preview';
                newPreview.src = e.target.result;
                newPreview.className = 'rounded-circle';
                newPreview.width = 120;
                newPreview.height = 120;
                newPreview.style = 'object-fit:cover; border:4px solid #4361ee;';
                newPreview.alt = 'Preview Foto';
                
                // Ganti avatar dengan preview
                if (avatar) {
                    avatar.parentNode.replaceChild(newPreview, avatar);
                }
            }
            
            // Sembunyikan avatar jika ada
            if (avatar) {
                avatar.style.display = 'none';
            }
        };
        reader.readAsDataURL(input.files[0]);
    }
}

// Untuk menghandle saat form di-reset atau user membatalkan pilihan file
document.getElementById('fotoInput').addEventListener('change', function(e) {
    if (!this.files || !this.files[0]) {
        var preview = document.getElementById('preview');
        var avatar = document.getElementById('previewAvatar');
        
        if (preview) {
            preview.classList.add('d-none');
        }
        if (avatar) {
            avatar.style.display = 'inline-flex';
        }
    }
});
</script>
@endsection