@extends('layouts.dashboard')
@section('title', 'Input Pelanggan')
@section('content')
<div class="mb-4"><h2 class="fw-bold mb-1">Input Pelanggan</h2><p class="text-secondary mb-0">Tambahkan data pelanggan baru.</p></div>
<div class="row"><div class="col-12 col-lg-7"><div class="card border-0 shadow-sm"><div class="card-body p-4"><form action="{{ route('pelanggan.store') }}" method="post">@csrf
<div class="mb-3"><label class="form-label" for="pel_nama">Nama Pelanggan</label><input id="pel_nama" name="pel_nama" value="{{ old('pel_nama') }}" class="form-control @error('pel_nama') is-invalid @enderror" required>@error('pel_nama')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="pel_alamat">Alamat</label><textarea id="pel_alamat" name="pel_alamat" rows="3" class="form-control @error('pel_alamat') is-invalid @enderror" required>{{ old('pel_alamat') }}</textarea>@error('pel_alamat')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="mb-3"><label class="form-label" for="pel_hp">Nomor HP</label><input id="pel_hp" name="pel_hp" value="{{ old('pel_hp') }}" class="form-control @error('pel_hp') is-invalid @enderror" required>@error('pel_hp')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
<div class="d-flex gap-2"><button class="btn btn-primary"><i class="bi bi-floppy me-1"></i> Simpan</button><a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">Batal</a></div>
</form></div></div></div></div>
@endsection
