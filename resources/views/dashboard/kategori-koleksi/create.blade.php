@extends('layouts.app')

@section('title', 'Tambah Kategori Koleksi - Museum')
@section('breadcrumb', 'Tambah Kategori Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-plus-circle page-title-icon"></i>Tambah Kategori Koleksi</h2>
                <p class="text-muted mb-0">Tambahkan kategori koleksi museum baru</p>
            </div>
            <a href="{{ route('kategori-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('kategori-koleksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nama" class="form-label fw-bold"><i class="fas fa-tag text-info me-1"></i>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama') }}" placeholder="Contoh: Arkeologi" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('kategori-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-info text-white"><i class="fas fa-save me-1"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
