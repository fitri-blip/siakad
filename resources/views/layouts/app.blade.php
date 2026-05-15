<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIAKAD+') | Sistem Informasi Akademik</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --sidebar-width: 260px;
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --success: #2ec4b6;
            --warning: #ff9f1c;
            --danger: #e71d36;
            --info: #4cc9f0;
            --dark: #1a1a2e;
            --sidebar-bg: #0f0f1a;
            --card-shadow: 0 4px 20px rgba(0,0,0,0.08);
        }
        
        * { font-family: 'Poppins', sans-serif; margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            background: #f1f5f9; 
            color: #334155;
            min-height: 100vh;
        }
        
        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed; top: 0; left: 0; width: var(--sidebar-width); height: 100vh;
            background: var(--sidebar-bg); color: #fff; overflow-y: auto; z-index: 1000;
            transition: all 0.3s;
        }
        
        .sidebar-brand {
            padding: 25px 20px; text-align: center;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }
        
        .sidebar-brand .logo {
            width: 50px; height: 50px; background: rgba(255,255,255,0.2);
            border-radius: 15px; display: inline-flex; align-items: center; justify-content: center;
            font-size: 1.5rem; margin-bottom: 10px;
        }
        
        .sidebar-brand h5 { font-weight: 700; font-size: 1rem; letter-spacing: 1px; margin: 0; }
        .sidebar-brand small { opacity: 0.8; font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; }
        
        .sidebar-user {
            padding: 15px 20px; display: flex; align-items: center; gap: 12px;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }
        
        .sidebar-user .avatar {
            width: 40px; height: 40px; border-radius: 12px; display: flex; align-items: center;
            justify-content: center; font-weight: 600; font-size: 1rem; flex-shrink: 0;
        }
        
        .avatar-admin { background: linear-gradient(135deg, #e71d36, #c1121f); }
        .avatar-dosen { background: linear-gradient(135deg, #ff9f1c, #e85d04); }
        .avatar-mahasiswa { background: linear-gradient(135deg, #4361ee, #3a56d4); }
        
        .sidebar-nav { padding: 10px 0; }
        
        .sidebar-nav .nav-section {
            padding: 20px 20px 8px; font-size: 0.65rem; text-transform: uppercase;
            color: rgba(255,255,255,0.3); letter-spacing: 2px; font-weight: 700;
        }
        
        .sidebar-nav a {
            display: flex; align-items: center; padding: 10px 20px; margin: 3px 12px;
            color: rgba(255,255,255,0.7); text-decoration: none; gap: 10px;
            font-size: 0.85rem; border-radius: 10px; transition: all 0.2s;
        }
        
        .sidebar-nav a:hover, .sidebar-nav a.active {
            background: rgba(255,255,255,0.08); color: #fff;
        }
        
        .sidebar-nav a.active {
            background: var(--primary); color: #fff; font-weight: 500;
        }
        
        .sidebar-nav a i { width: 20px; text-align: center; font-size: 1rem; }
        
        /* ========== MAIN CONTENT ========== */
        .main-content { margin-left: var(--sidebar-width); min-height: 100vh; transition: all 0.3s; }
        
        .topbar {
            background: #fff; padding: 15px 25px; box-shadow: 0 1px 3px rgba(0,0,0,0.04);
            display: flex; justify-content: space-between; align-items: center;
            position: sticky; top: 0; z-index: 999;
        }
        
        .topbar h5 { font-weight: 600; color: var(--dark); margin: 0; }
        
        .content-wrapper { padding: 25px; }
        
        /* ========== CARDS ========== */
        .card {
            border: none; border-radius: 16px; box-shadow: var(--card-shadow);
            margin-bottom: 24px; transition: all 0.3s; background: #fff;
        }
        
        .card:hover { box-shadow: 0 8px 30px rgba(0,0,0,0.12); }
        
        .card-header {
            background: #fff; border-bottom: 1px solid #f1f5f9;
            padding: 18px 24px; font-weight: 600; border-radius: 16px 16px 0 0 !important;
            font-size: 0.95rem; color: var(--dark);
        }
        
        .card-body { padding: 24px; }
        
        .stat-card {
            border-radius: 16px; padding: 24px; color: #fff; position: relative;
            overflow: hidden; min-height: 130px; border: none; transition: all 0.3s;
        }
        
        .stat-card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.15); }
        
        .stat-card .stat-icon {
            position: absolute; right: 15px; bottom: 0; font-size: 5rem; opacity: 0.15;
        }
        
        .stat-card .stat-label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; opacity: 0.9; }
        .stat-card .stat-value { font-size: 2.2rem; font-weight: 700; margin: 5px 0; }
        
        /* ========== TABLE ========== */
        .table { margin: 0; }
        .table thead th {
            background: #f8fafc; border-top: none; font-weight: 600; font-size: 0.78rem;
            color: #64748b; text-transform: uppercase; letter-spacing: 0.5px; padding: 14px 18px;
        }
        .table tbody td { padding: 14px 18px; vertical-align: middle; font-size: 0.9rem; }
        .table-hover tbody tr:hover { background: #f8fafc; }
        
        /* ========== BADGES ========== */
        .badge { padding: 6px 12px; border-radius: 8px; font-weight: 500; font-size: 0.78rem; }
        
        /* ========== BUTTONS ========== */
        .btn { border-radius: 10px; padding: 9px 18px; font-weight: 500; font-size: 0.88rem; transition: all 0.2s; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); transform: translateY(-1px); box-shadow: 0 4px 15px rgba(67,97,238,0.3); }
        .btn-sm { padding: 6px 14px; font-size: 0.8rem; border-radius: 8px; }
        
        /* ========== FORM ========== */
        .form-control, .form-select {
            border-radius: 10px; border: 1.5px solid #e2e8f0; padding: 10px 14px;
            font-size: 0.9rem; transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--primary); box-shadow: 0 0 0 0.2rem rgba(67,97,238,0.1);
        }
        
        /* ========== MODAL ========== */
        .modal-content { border: none; border-radius: 20px; overflow: hidden; }
        .modal-header { border-bottom: none; padding: 20px 24px 10px; }
        .modal-footer { border-top: none; padding: 10px 24px 20px; }
        
        /* ========== ALERT ========== */
        .alert { border: none; border-radius: 12px; padding: 14px 20px; }
        
        /* ========== RESPONSIVE ========== */
        @media (max-width: 768px) {
            .sidebar { margin-left: calc(-1 * var(--sidebar-width)); }
            .main-content { margin-left: 0; }
            .stat-card .stat-value { font-size: 1.6rem; }
        }
    </style>
    @yield('styles')
</head>
<body>

<div class="sidebar">
    <div class="sidebar-brand">
        <div class="logo"><i class="bi bi-mortarboard-fill"></i></div>
        <h5>SIAKAD+</h5>
        <small>Academic System</small>
    </div>
    
    <div class="sidebar-user">
        <div class="avatar avatar-{{ auth()->user()->role }}">
            {{ strtoupper(substr(auth()->user()->nama_lengkap ?? auth()->user()->username, 0, 1)) }}
        </div>
        <div>
            <strong style="font-size:0.85rem;">{{ auth()->user()->nama_lengkap ?? auth()->user()->username }}</strong>
            <br><small style="opacity:0.6;">{{ ucfirst(auth()->user()->role) }}</small>
        </div>
    </div>
    
    <nav class="sidebar-nav">
        <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-fill"></i> Dashboard
        </a>
        
        @if(auth()->user()->isAdmin())
            <div class="nav-section">Administrasi</div>
            <a href="{{ route('admin.periode.index') }}"><i class="bi bi-calendar-check"></i> Periode KRS</a>
            <a href="{{ route('admin.matakuliah.index') }}"><i class="bi bi-book"></i> Mata Kuliah</a>
            <a href="{{ route('admin.jadwal.index') }}"><i class="bi bi-calendar-week"></i> Jadwal Kuliah</a>
            <a href="{{ route('admin.nilai.index') }}"><i class="bi bi-pencil-square"></i> Kelola Nilai</a>
            <a href="{{ route('admin.ujian.index') }}"><i class="bi bi-clipboard-check"></i> Jadwal Ujian</a>
            <a href="{{ route('admin.dosen.index') }}"><i class="bi bi-person-badge"></i> Kelola Dosen</a>
            <a href="{{ route('admin.mahasiswa.index') }}"><i class="bi bi-people"></i> Kelola Mahasiswa</a>
            <a href="{{ route('admin.kelas.index') }}"><i class="bi bi-gear"></i> Kelola Kelas</a>
            <a href="{{ route('admin.absensi.index') }}"><i class="bi bi-clipboard-data"></i> Rekap Absensi</a>
        @endif
        
        @if(auth()->user()->isDosen())
    <div class="nav-section">Dosen</div>
    <a href="{{ route('dosen.dashboard') }}"><i class="bi bi-grid"></i> Dashboard</a>
    <a href="{{ route('dosen.jadwal') }}"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
    <a href="{{ route('dosen.nilai') }}"><i class="bi bi-pencil-square"></i> Input Nilai</a>
    <a href="{{ route('dosen.mahasiswa') }}"><i class="bi bi-people"></i> Mahasiswa</a>
    <a href="{{ route('dosen.absensi') }}"><i class="bi bi-clipboard-check"></i> Absensi</a>
@endif
        
        @if(auth()->user()->isMahasiswa())
    <div class="nav-section">Akademik</div>
    <a href="{{ route('mahasiswa.krs.index') }}"><i class="bi bi-journal-plus"></i> KRS Online</a>
    <a href="{{ route('mahasiswa.khs.index') }}"><i class="bi bi-file-text"></i> KHS</a>
    <a href="{{ route('mahasiswa.transkrip.index') }}"><i class="bi bi-mortarboard"></i> Transkrip</a>
    <a href="{{ route('mahasiswa.kartu-ujian.index') }}"><i class="bi bi-card-checklist"></i> Kartu Ujian</a>
    <a href="{{ route('mahasiswa.absensi') }}"><i class="bi bi-clipboard-check"></i> Absensi</a>
@endif
        
        <div class="nav-section">Akun</div>
        <a href="{{ route('profil.show') }}"><i class="bi bi-person-circle"></i> Profil Saya</a>
        <a href="{{ route('profil.password') }}"><i class="bi bi-shield-lock"></i> Ubah Password</a>
        <a href="{{ route('logout.page') }}" style="color:#ff6b6b;">
            <i class="bi bi-box-arrow-right"></i> Logout
        </a>
    </nav>
</div>

<div class="main-content">
    <div class="topbar">
        <h5>@yield('title', 'Dashboard')</h5>
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted small">{{ auth()->user()->username }}</span>
            <a href="{{ route('profil.show') }}" class="btn btn-sm btn-outline-primary rounded-pill">
                <i class="bi bi-person"></i>
            </a>
        </div>
    </div>
    
    <div class="content-wrapper">
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show d-flex align-items-center">
            <i class="bi bi-check-circle-fill me-2 fs-5"></i> {{ session('success') }}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center">
            <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i> {!! session('error') !!}
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@yield('scripts')
</body>
</html>