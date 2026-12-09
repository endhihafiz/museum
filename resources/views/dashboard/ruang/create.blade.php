@extends('layouts.app')

@section('title', 'Tambah Ruang - Museum')
@section('breadcrumb', 'Tambah Ruang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-plus-circle page-title-icon"></i>Tambah Ruang</h2>
                <p class="text-muted mb-0">Daftarkan ruang baru yang tersedia di museum</p>
            </div>
            <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('ruang.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="nama_ruang" class="form-label fw-bold">
                            <i class="fas fa-door-open text-info me-1"></i>Nama Ruang <span class="text-danger">*</span>
                        </label>
                        <input type="text" class="form-control @error('nama_ruang') is-invalid @enderror"
                            id="nama_ruang" name="nama_ruang" value="{{ old('nama_ruang') }}"
                            placeholder="Contoh: Ruang Pameran Utama, Ruang Seminar A..." required>
                        @error('nama_ruang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="kapasitas" class="form-label fw-bold">
                                <i class="fas fa-users text-primary me-1"></i>Kapasitas (orang)
                            </label>
                            <input type="number" class="form-control @error('kapasitas') is-invalid @enderror"
                                id="kapasitas" name="kapasitas" value="{{ old('kapasitas') }}"
                                placeholder="Contoh: 50" min="1">
                            @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="lokasi" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt text-danger me-1"></i>Lokasi / Lantai
                            </label>
                            <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                                id="lokasi" name="lokasi" value="{{ old('lokasi') }}"
                                placeholder="Contoh: Lantai 1, Gedung Timur">
                            @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="aktif" class="form-label fw-bold">
                            <i class="fas fa-toggle-on text-success me-1"></i>Status Ruang
                        </label>
                        <select class="form-select @error('aktif') is-invalid @enderror" id="aktif" name="aktif">
                            <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif — dapat dipinjam</option>
                            <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Nonaktif — dalam perawatan / tidak dapat dipinjam</option>
                        </select>
                        @error('aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('ruang.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-info text-white">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

