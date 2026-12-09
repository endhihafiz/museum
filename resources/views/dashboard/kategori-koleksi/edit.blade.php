@extends('layouts.app')

@section('title', 'Edit Kategori Koleksi - Museum')
@section('breadcrumb', 'Edit Kategori Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <x-page-header layout="flex" icon="fa-edit" title="Edit Kategori Koleksi">
            Perbarui nama kategori koleksi museum
            <x-slot:actions>
                <a href="{{ route('kategori-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
            </x-slot:actions>
        </x-page-header>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('kategori-koleksi.update', $kategoriKoleksi) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label for="nama" class="form-label fw-bold"><i class="fas fa-tag text-info me-1"></i>Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $kategoriKoleksi->nama) }}" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('kategori-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i>Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
