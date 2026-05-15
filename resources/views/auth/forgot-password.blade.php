<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>body{min-height:100vh;background:linear-gradient(135deg,#f6c23e,#dda20a);display:flex;align-items:center;justify-content:center;font-family:'Segoe UI',sans-serif}.card{width:100%;max-width:400px;border-radius:20px;border:none}.card-header{background:#f6c23e;text-align:center;padding:25px;border-radius:20px 20px 0 0}.card-body{padding:30px}.btn-warning{padding:12px;font-weight:600;width:100%}</style>
</head>
<body>
<div class="card">
    <div class="card-header"><h5>Lupa Password</h5></div>
    <div class="card-body">
        @if(session('success'))<div class="alert alert-success">{{session('success')}}</div>@endif
        @if($errors->any())<div class="alert alert-danger">{{$errors->first()}}</div>@endif
        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3"><label>Username</label><input type="text" name="username" class="form-control" required></div>
            <button type="submit" class="btn btn-warning">Kirim Link Reset</button>
        </form>
        <div class="text-center mt-3"><a href="{{ route('login') }}">Kembali ke Login</a></div>
    </div>
</div>
</body>
</html>