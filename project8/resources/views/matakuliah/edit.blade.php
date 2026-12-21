@extends('layouts.dashboard')

@section('title', 'Edit Matakuliah')

@section('content')
    <div class="mb-4">
        <h2 class="fw-bold mb-1">Edit Matakuliah</h2>
        <p class="text-secondary mb-0">Perbarui data mata kuliah.</p>
    </div>

    <div class="row">
        <div class="col-12 col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-body p-4">
                    <form action="{{ route('matakuliah.update', $matakuliah) }}" method="post">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="kode_mk" class="form-label">Kode Mata Kuliah</label>
                            <input type="text" class="form-control @error('kode_mk') is-invalid @enderror"
                                id="kode_mk" name="kode_mk" value="{{ old('kode_mk', $matakuliah->kode_mk) }}">
                            @error('kode_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="nama_mk" class="form-label">Nama Mata Kuliah</label>
                            <input type="text" class="form-control @error('nama_mk') is-invalid @enderror"
                                id="nama_mk" name="nama_mk" value="{{ old('nama_mk', $matakuliah->nama_mk) }}">
                            @error('nama_mk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="sks" class="form-label">SKS</label>
                            <input type="number" min="1" max="6"
                                class="form-control @error('sks') is-invalid @enderror"
                                id="sks" name="sks" value="{{ old('sks', $matakuliah->sks) }}">
                            @error('sks')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="semester" class="form-label">Semester</label>
                            <input type="number" min="1" max="14"
                                class="form-control @error('semester') is-invalid @enderror"
                                id="semester" name="semester" value="{{ old('semester', $matakuliah->semester) }}">
                            @error('semester')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Update
                            </button>
                            <a href="{{ route('matakuliah.index') }}" class="btn btn-secondary">
                                <i class="bi bi-x-circle me-1"></i> Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
