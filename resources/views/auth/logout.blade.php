@extends('layouts.app')

@section('title', 'Logout')

@section('content')
<div class="card mx-auto" style="max-width: 480px; margin-top: 50px;">
    <div class="card-body text-center">
        <h3 class="card-title mb-3">Konfirmasi Logout</h3>
        <p class="text-muted mb-4">Anda akan keluar dari sistem. Tekan tombol "Logout" untuk melanjutkan.</p>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger btn-lg w-100">Logout</button>
        </form>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-sm mt-3">Batal</a>
    </div>
</div>
@endsection