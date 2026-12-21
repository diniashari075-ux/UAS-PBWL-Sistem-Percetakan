@extends('layouts.dashboard')
@section('title', 'Input Layanan')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Input Layanan</h2><p class="text-secondary mb-0">Tambahkan jenis layanan percetakan.</p></div>
<div class="row"><div class="col-12 col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form action="{{ route('layanan.store') }}" method="post">@csrf
<div class="mb-3"><label class="form-label" for="lay_jenis">Jenis Layanan</label><input id="lay_jenis" name="lay_jenis" value="{{ old('lay_jenis') }}" class="form-control @error('lay_jenis') is-invalid @enderror" placeholder="Contoh: Cetak Dokumen A4" required>@error('lay_jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="lay_harga">Harga per Lembar (Rp)</label><input type="number" min="0" id="lay_harga" name="lay_harga" value="{{ old('lay_harga') }}" class="form-control @error('lay_harga') is-invalid @enderror" required>@error('lay_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Simpan</button><a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a></div>
</form></div></div></div></div>
@endsection
