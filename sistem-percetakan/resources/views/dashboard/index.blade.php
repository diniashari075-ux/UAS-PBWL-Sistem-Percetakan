@extends('layouts.dashboard')
@section('title', 'Dashboard')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Dashboard</h2><p class="text-secondary mb-0">Ringkasan pengelolaan Sistem Informasi Percetakan.</p></div>
<div class="alert alert-primary d-flex align-items-center" role="alert"><i class="bi bi-printer-fill fs-4 me-3"></i><div>Selamat datang, <strong>{{ auth()->user()->user_namalengkap }}</strong>. Kelola pelanggan, layanan, dan transaksi percetakan dari halaman ini.</div></div>
<div class="row g-3 mb-4">
    <div class="col-12 col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body d-flex justify-content-between align-items-center"><div><div class="text-secondary small">Total Pelanggan</div><div class="fs-3 fw-bold">{{ $totalPelanggan }}</div></div><div class="rounded-circle bg-primary-subtle text-primary p-3"><i class="bi bi-people fs-4"></i></div></div></div></div>
    <div class="col-12 col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body d-flex justify-content-between align-items-center"><div><div class="text-secondary small">Jenis Layanan</div><div class="fs-3 fw-bold">{{ $totalLayanan }}</div></div><div class="rounded-circle bg-success-subtle text-success p-3"><i class="bi bi-printer fs-4"></i></div></div></div></div>
    <div class="col-12 col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body d-flex justify-content-between align-items-center"><div><div class="text-secondary small">Total Transaksi</div><div class="fs-3 fw-bold">{{ $totalTransaksi }}</div></div><div class="rounded-circle bg-warning-subtle text-warning p-3"><i class="bi bi-receipt fs-4"></i></div></div></div></div>
    <div class="col-12 col-sm-6 col-xl-3"><div class="card border-0 shadow-sm h-100"><div class="card-body d-flex justify-content-between align-items-center"><div><div class="text-secondary small">Total Nilai Transaksi</div><div class="fs-5 fw-bold">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</div></div><div class="rounded-circle bg-info-subtle text-info p-3"><i class="bi bi-cash-stack fs-4"></i></div></div></div></div>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3"><strong>Transaksi Terbaru</strong></div>
    <div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>No.</th><th>Pelanggan</th><th>Layanan</th><th>Tanggal Masuk</th><th>Total</th></tr></thead><tbody>
    @forelse ($transaksiTerbaru as $row)
        <tr><td>{{ $loop->iteration }}</td><td>{{ $row->pelanggan?->pel_nama ?? '-' }}</td><td>{{ $row->layanan?->lay_jenis ?? '-' }}</td><td>{{ $row->trans_tgl_masuk?->format('d-m-Y') }}</td><td>Rp {{ number_format($row->trans_total, 0, ',', '.') }}</td></tr>
    @empty <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada transaksi.</td></tr> @endforelse
    </tbody></table></div>
</div>
@endsection
