@extends('layouts.app')

@section('title', 'Tambah Perawatan Koleksi - Museum')
@section('breadcrumb', 'Tambah Perawatan Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-plus-circle page-title-icon"></i>Tambah Perawatan Koleksi</h2>
                <p class="text-muted mb-0">Catat perawatan / konservasi yang dilakukan pada koleksi museum</p>
            </div>
            <a href="{{ route('perawatan-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('perawatan-koleksi.store') }}" method="POST">
                    @csrf
                    <div class="mb-4">
                        <label for="koleksi_museum_id" class="form-label fw-bold"><i class="fas fa-landmark text-info me-1"></i>Koleksi <span class="text-danger">*</span></label>
                        <select class="form-select @error('koleksi_museum_id') is-invalid @enderror" id="koleksi_museum_id" name="koleksi_museum_id" required>
                            <option value="">-- Pilih Koleksi --</option>
                            @foreach($koleksis as $koleksi)
                                <option value="{{ $koleksi->id }}" {{ (string) old('koleksi_museum_id', $koleksiTerpilih) === (string) $koleksi->id ? 'selected' : '' }}>
                                    {{ $koleksi->nama_koleksi }}{{ $koleksi->nomor_registrasi ? ' (' . $koleksi->nomor_registrasi . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('koleksi_museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_perawatan" class="form-label fw-bold"><i class="fas fa-calendar-alt text-info me-1"></i>Tanggal Perawatan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_perawatan') is-invalid @enderror" id="tanggal_perawatan" name="tanggal_perawatan" value="{{ old('tanggal_perawatan', date('Y-m-d')) }}" required>
                            @error('tanggal_perawatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="petugas" class="form-label fw-bold"><i class="fas fa-user-cog text-info me-1"></i>Petugas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('petugas') is-invalid @enderror" id="petugas" name="petugas" value="{{ old('petugas') }}" placeholder="Nama petugas yang melakukan perawatan" required>
                            @error('petugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="jenis_perawatan" class="form-label fw-bold"><i class="fas fa-tools text-info me-1"></i>Jenis Perawatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('jenis_perawatan') is-invalid @enderror" id="jenis_perawatan" name="jenis_perawatan" value="{{ old('jenis_perawatan') }}" placeholder="Contoh: Pembersihan, fumigasi, perbaikan kerusakan ringan" required>
                        @error('jenis_perawatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-bold"><i class="fas fa-sticky-note text-info me-1"></i>Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="4" placeholder="Catatan tambahan mengenai kondisi koleksi atau proses perawatan (opsional)">{{ old('catatan') }}</textarea>
                        @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('perawatan-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-info text-white"><i class="fas fa-save me-1"></i>Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
