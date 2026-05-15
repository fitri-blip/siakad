@extends('layouts.app')
@section('title','Ubah Password')
@section('content')

<div class="row justify-content-center">
    <div class="col-lg-5">
        <div class="card">
            <div class="card-header"><i class="bi bi-shield-lock me-2"></i>Ubah Password</div>
            <div class="card-body">
                @if($errors->any())<div class="alert alert-danger rounded-3">{{$errors->first()}}</div>@endif
                <form method="POST" action="{{ route('profil.password.update') }}">
                    @csrf @method('PUT')
                    <div class="mb-3"><label class="fw-semibold">Password Lama</label><input type="password" name="password_lama" class="form-control" required></div>
                    <div class="mb-3"><label class="fw-semibold">Password Baru (min 6)</label><input type="password" name="password_baru" class="form-control" required></div>
                    <div class="mb-3"><label class="fw-semibold">Konfirmasi Password</label><input type="password" name="password_baru_confirmation" class="form-control" required></div>
                    <button type="submit" class="btn btn-warning rounded-pill w-100"><i class="bi bi-key"></i> Ubah Password</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection