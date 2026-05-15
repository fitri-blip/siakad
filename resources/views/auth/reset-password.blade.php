<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{min-height:100vh;background:linear-gradient(135deg,#e74a3b,#c0392b);display:flex;align-items:center;justify-content:center;font-family:'Segoe UI',sans-serif}.card{width:100%;max-width:400px;border-radius:20px;border:none}.card-header{background:#e74a3b;color:#fff;text-align:center;padding:25px;border-radius:20px 20px 0 0}.card-body{padding:30px}.btn-danger{padding:12px;font-weight:600;width:100%}</style>
</head>
<body>
<div class="card">
    <div class="card-header"><h5>Reset Password</h5></div>
    <div class="card-body">
        @if($errors->any())<div class="alert alert-danger">{{$errors->first()}}</div>@endif
        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="username" value="{{ $username }}">
            <div class="mb-3"><label>Password Baru</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label>Konfirmasi Password</label><input type="password" name="password_confirmation" class="form-control" required></div>
            <button type="submit" class="btn btn-danger">Reset Password</button>
        </form>
    </div>
</div>
</body>
</html>