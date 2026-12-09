@extends('layouts.app')

@section('title', 'Edit Ruang - Museum')
@section('breadcrumb', 'Edit Ruang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-edit page-title-icon"></i>Edit Ruang</h2>
                <p class="text-muted mb-0">Perbarui data ruang</p>
            </div>
            <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('ruang.update', $ruang) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="nama_ruang" class="form-label fw-bold">
                            <i class="fas fa-door-open text-info me-1"></i>Nama Ruang <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_ruang') is-invalid @enderror"
                            id="nama_ruang" name="nama_ruang"
                            value="{{ old('nama_ruang', $ruang->nama_ruang) }}" required>
                        @error('nama_ruang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="kapasitas" class="form-label fw-bold">
                                <i class="fas fa-users text-primary me-1"></i>Kapasitas (orang)
                            </label>
                            <input type="number" class="form-control @error('kapasitas') is-invalid @enderror"
                                id="kapasitas" name="kapasitas"
                                value="{{ old('kapasitas', $ruang->kapasitas) }}" min="1">
                            @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="lokasi" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>Lokasi / Lantai
                            </label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                                id="lokasi" name="lokasi"
                                value="{{ old('lokasi', $ruang->lokasi) }}">
                            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="aktif" class="form-label fw-bold">
                            <i class="fas fa-toggle-on text-success me-1"></i>Status Ruang
                        </label>
                        <select class="form-select @error('aktif') is-invalid @enderror" id="aktif" name="aktif">
                            <option value="1" {{ old('aktif', $ruang->aktif ? '1' : '0') == '1' ? 'selected' : '' }}>Aktif — dapat dipinjam</option>
                            <option value="0" {{ old('aktif', $ruang->aktif ? '1' : '0') == '0' ? 'selected' : '' }}>Nonaktif — dalam perawatan / tidak dapat dipinjam</option>
                        </select>
                        @error('aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        <div class="form-text">Ruang nonaktif tidak muncul di pilihan ruang saat membuat peminjaman baru dan tidak dapat dipinjam.</div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

