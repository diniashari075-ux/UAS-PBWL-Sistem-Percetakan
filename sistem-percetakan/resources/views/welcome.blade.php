@extends('layouts.guest')
@section('title', 'Beranda')

@section('content')
<section class="home-hero">
    <div class="row align-items-center g-5">
        <div class="col-lg-7">
            <span class="badge bg-primary mb-3 px-2 py-2">Project 8 · Laravel 13</span>
            <h1 class="home-title fw-bold mb-2">Sistem Informasi Percetakan Berbasis Web</h1>
            <p class="home-description text-secondary mb-3">
                Kelola data pelanggan, layanan percetakan, dan transaksi pemesanan dengan lebih mudah
                melalui satu sistem informasi yang terintegrasi.
            </p>
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-grid me-1"></i> Buka Dashboard
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-primary btn-lg">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login Administrator
                </a>
            @endauth
        </div>

        <div class="col-lg-5">
            <div class="card border-0 shadow-sm home-mvc-card">
                <div class="card-body p-4">
                    <h5 class="fw-bold mb-3">Alur MVC Laravel</h5>
                    <ol class="home-mvc-list mb-0">
                        <li>Route menerima request dari pengguna.</li>
                        <li>Controller mengatur proses aplikasi.</li>
                        <li>Model mengakses dan mengelola database.</li>
                        <li>Blade View menampilkan halaman kepada pengguna.</li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
