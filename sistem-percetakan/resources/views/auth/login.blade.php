@extends('layouts.guest')
@section('title', 'Login Administrator')
@section('content')
<div class="card border-0 shadow-sm login-card">
    <div class="card-body p-4 p-md-5">
        <div class="text-center mb-4">
            <img src="{{ asset('img/logo-percetakan.svg') }}" alt="Logo" style="width:76px;height:76px">
            <h2 class="fw-bold mt-3 mb-1">Login Administrator</h2>
            <p class="text-secondary mb-0">Masuk untuk mengelola data percetakan.</p>
        </div>
        @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if ($errors->any()) <div class="alert alert-danger"><i class="bi bi-exclamation-circle me-1"></i>{{ $errors->first() }}</div> @endif
        <form action="{{ route('login.store') }}" method="post">
            @csrf
            <div class="mb-3">
                <label for="user_name" class="form-label">Username</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-person"></i></span><input type="text" class="form-control" id="user_name" name="user_name" value="{{ old('user_name') }}" placeholder="Masukkan username" required autofocus></div>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Password</label>
                <div class="input-group"><span class="input-group-text"><i class="bi bi-lock"></i></span><input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required></div>
            </div>
            <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right me-1"></i> Login</button>
        </form>
        <div class="text-center mt-4 small text-secondary">Akses khusus administrator percetakan.</div>
    </div>
</div>
@endsection
