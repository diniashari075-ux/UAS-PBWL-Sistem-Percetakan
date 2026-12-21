<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Percetakan') | Sistem Informasi Percetakan</title>
    <link rel="shortcut icon" href="{{ asset('img/logo-percetakan.svg') }}" type="image/svg+xml">
    <link href="{{ asset('bootstrap/css/bootstrap.min.css') }}" rel="stylesheet">
    <link href="{{ asset('bootstrap-icons/bootstrap-icons.min.css') }}" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body class="guest-page bg-light d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand bg-white border-bottom shadow-sm guest-navbar">
    <div class="container">
        <a href="{{ route('home') }}" class="navbar-brand d-flex align-items-center gap-2 mb-0">
            <img src="{{ asset('img/logo-percetakan.svg') }}" class="guest-logo" alt="Logo Sistem Informasi Percetakan">
            <span class="fw-bold text-dark">Sistem Informasi Percetakan</span>
        </a>
        <div class="ms-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary px-3">
                    <i class="bi bi-grid me-1"></i> Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary px-3">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </a>
            @endauth
        </div>
    </div>
</nav>

<main class="container flex-grow-1 d-flex align-items-center py-5 guest-main">
    <div class="w-100">@yield('content')</div>
</main>

<footer class="border-top bg-white text-secondary py-3 guest-footer">
    <div class="container">Project 8 Pemrograman Berbasis Web · Sistem Informasi Percetakan</div>
</footer>
<script src="{{ asset('bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
