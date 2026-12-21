@extends('layouts.dashboard')
@section('title', 'Layanan')
@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4"><div><h2 class="fw-bold mb-1">Layanan Percetakan</h2><p class="text-secondary mb-0">Daftar jenis layanan dan harga satuan.</p></div><a href="{{ route('layanan.create') }}" class="btn btn-primary align-self-start"><i class="bi bi-plus-circle me-1"></i> Input Layanan</a></div>
@if (session('success')) <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="bi bi-check-circle me-1"></i>{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div> @endif
@if (session('error')) <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="bi bi-exclamation-triangle me-1"></i>{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div> @endif

<form method="get" class="row g-2 mb-3"><div class="col-12 col-md-5"><input type="search" name="q" value="{{ $q }}" class="form-control" placeholder="Cari jenis layanan..."></div><div class="col-auto"><button class="btn btn-outline-primary"><i class="bi bi-search me-1"></i> Cari</button> <a href="{{ route('layanan.index') }}" class="btn btn-outline-secondary">Reset</a></div></form>
<div class="card border-0 shadow-sm"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead class="table-light"><tr><th>NO</th><th>JENIS LAYANAN</th><th>HARGA PER LEMBAR</th><th>AKSI</th></tr></thead><tbody>
@forelse ($layanan as $row)<tr><td>{{ $layanan->firstItem() + $loop->index }}</td><td class="fw-semibold">{{ $row->lay_jenis }}</td><td>Rp {{ number_format($row->lay_harga, 0, ',', '.') }}</td><td><div class="d-flex gap-2"><a href="{{ route('layanan.edit', $row) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a><form action="{{ route('layanan.destroy', $row) }}" method="post" onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">@csrf @method('DELETE')<button class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Hapus</button></form></div></td></tr>
@empty <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada data layanan.</td></tr> @endforelse
</tbody></table></div><div class="card-body">{{ $layanan->links() }}</div></div>
@endsection
