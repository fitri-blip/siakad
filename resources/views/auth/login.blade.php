<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIAKAD+</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Poppins', sans-serif; }
        body { 
            min-height: 100vh; 
            background: linear-gradient(135deg, #0f0f1a 0%, #1a1a2e 50%, #16213e 100%);
            display: flex; align-items: center; justify-content: center; padding: 20px;
            position: relative; overflow: hidden;
        }
        body::before {
            content: ''; position: absolute; width: 600px; height: 600px;
            background: radial-gradient(circle, rgba(67,97,238,0.15) 0%, transparent 70%);
            top: -200px; right: -200px; border-radius: 50%;
        }
        body::after {
            content: ''; position: absolute; width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(46,196,182,0.1) 0%, transparent 70%);
            bottom: -100px; left: -100px; border-radius: 50%;
        }
        .login-card {
            background: rgba(255,255,255,0.95); backdrop-filter: blur(10px);
            border-radius: 24px; width: 100%; max-width: 420px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.3); position: relative; z-index: 1;
            overflow: hidden;
        }
        .login-header {
            background: linear-gradient(135deg, #4361ee, #3a56d4);
            color: #fff; text-align: center; padding: 35px 30px;
        }
        .login-header .logo {
            width: 65px; height: 65px; background: rgba(255,255,255,0.2);
            border-radius: 18px; display: inline-flex; align-items: center;
            justify-content: center; font-size: 2rem; margin-bottom: 12px;
        }
        .login-header h3 { font-weight: 700; margin: 0; letter-spacing: 2px; }
        .login-header p { opacity: 0.85; margin: 5px 0 0; font-size: 0.85rem; }
        .login-body { padding: 30px; }
        .form-control {
            border-radius: 12px; padding: 12px 16px; border: 2px solid #e2e8f0;
            font-size: 0.95rem; transition: all 0.3s;
        }
        .form-control:focus { border-color: #4361ee; box-shadow: 0 0 0 0.2rem rgba(67,97,238,0.1); }
        .input-group-text {
            border-radius: 12px 0 0 12px; border: 2px solid #e2e8f0; border-right: none;
            background: #f8fafc; color: #64748b;
        }
        .input-group .form-control { border-radius: 0 12px 12px 0; border-left: none; }
        .btn-login {
            background: linear-gradient(135deg, #4361ee, #3a56d4); border: none;
            color: #fff; font-weight: 600; padding: 14px; border-radius: 12px;
            font-size: 1rem; width: 100%; transition: all 0.3s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(67,97,238,0.4); }
        .login-footer { text-align: center; padding: 20px; background: #f8fafc; font-size: 0.9rem; }
        .login-footer a { color: #4361ee; text-decoration: none; font-weight: 600; }
    </style>
</head>
<body>
<div class="login-card">
    <div class="login-header">
        <div class="logo"><i class="bi bi-mortarboard-fill"></i></div>
        <h3>SIAKAD+</h3>
        <p>Sistem Informasi Akademik</p>
    </div>
    <div class="login-body">
        @if($errors->any())
        <div class="alert alert-danger rounded-3">{{ $errors->first() }}</div>
        @endif
        @if(session('success'))
        <div class="alert alert-success rounded-3">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-semibold">Email atau Username</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input type="text" name="login" class="form-control" value="{{ old('login') }}" placeholder="admin / email@kampus.ac.id" required autofocus>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label fw-semibold">Password</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password" required>
                    <span class="input-group-text" style="border-radius:0 12px 12px 0;border-left:none;cursor:pointer;" onclick="togglePassword()">
                        <i class="bi bi-eye" id="toggleIcon"></i>
                    </span>
                </div>
            </div>
            <div class="text-end mb-3">
                <a href="{{ route('password.request') }}" class="text-danger small text-decoration-none">Lupa Password?</a>
            </div>
            <button type="submit" class="btn-login"><i class="bi bi-box-arrow-in-right me-2"></i>Masuk</button>
        </form>

        <div class="text-center mt-3">
            <p class="mb-0">Belum punya akun?</p>
            <a href="{{ route('register') }}" class="btn btn-outline-primary rounded-pill w-100 mt-2">
                <i class="bi bi-person-plus"></i> Daftar Sekarang
            </a>
        </div>
    </div>
    <div class="login-footer">
        &copy; 2026 SIAKAD+. All rights reserved.
    </div>
</div>

<script>
function togglePassword() {
    const p = document.getElementById('password');
    const i = document.getElementById('toggleIcon');
    if (p.type === 'password') { p.type = 'text'; i.classList.replace('bi-eye','bi-eye-slash'); }
    else { p.type = 'password'; i.classList.replace('bi-eye-slash','bi-eye'); }
}
</script>
</body>
</html>