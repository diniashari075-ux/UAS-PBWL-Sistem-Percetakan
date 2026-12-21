@extends('layouts.dashboard')
@section('title', 'Edit Layanan')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Edit Layanan</h2><p class="text-secondary mb-0">Perbarui jenis layanan dan harga.</p></div>
<div class="row"><div class="col-12 col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form action="{{ route('layanan.update', $layanan) }}" method="post">@csrf @method('PUT')
<div class="mb-3"><label class="form-label" for="lay_jenis">Jenis Layanan</label><input id="lay_jenis" name="lay_jenis" value="{{ old('lay_jenis', $layanan->lay_jenis) }}" class="form-control @error('lay_jenis') is-invalid @enderror" required>@error('lay_jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="lay_harga">Harga per Lembar (Rp)</label><input type="number" min="0" id="lay_harga" name="lay_harga" value="{{ old('lay_harga', $layanan->lay_harga) }}" class="form-control @error('lay_harga') is-invalid @enderror" required>@error('lay_harga')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Update</button><a href="{{ route('layanan.index') }}" class="btn btn-secondary">Batal</a></div>
</form></div></div></div></div>
@endsection
