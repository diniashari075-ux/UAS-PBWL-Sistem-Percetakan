@extends('layouts.dashboard')

@section('title', 'Matakuliah')

@section('content')
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
        <div>
            <h2 class="fw-bold mb-1">Matakuliah</h2>
            <p class="text-secondary mb-0">Daftar data mata kuliah.</p>
        </div>
        <a href="{{ route('matakuliah.create') }}" class="btn btn-primary align-self-start">
            <i class="bi bi-journal-plus me-1"></i> Input Matakuliah
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>NO</th>
                        <th>KODE MK</th>
                        <th>NAMA MATA KULIAH</th>
                        <th>SKS</th>
                        <th>SEMESTER</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($matakuliahs as $row)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $row->kode_mk }}</td>
                            <td>{{ $row->nama_mk }}</td>
                            <td>{{ $row->sks }}</td>
                            <td>{{ $row->semester }}</td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('matakuliah.edit', $row) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <form action="{{ route('matakuliah.destroy', $row) }}" method="post"
                                        onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-secondary py-4">Belum ada data mata kuliah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
