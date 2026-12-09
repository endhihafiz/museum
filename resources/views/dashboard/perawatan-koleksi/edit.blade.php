@extends('layouts.app')

@section('title', 'Edit Perawatan Koleksi - Museum')
@section('breadcrumb', 'Edit Perawatan Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-edit page-title-icon"></i>Edit Perawatan Koleksi</h2>
                <p class="text-muted mb-0">Perbarui catatan perawatan / konservasi koleksi museum</p>
            </div>
            <a href="{{ route('perawatan-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('perawatan-koleksi.update', $perawatanKoleksi) }}" method="POST">
                    @csrf @method('PUT')
                    <div class="mb-4">
                        <label for="koleksi_museum_id" class="form-label fw-bold"><i class="fas fa-landmark text-info me-1"></i>Koleksi <span class="text-danger">*</span></label>
                        <select class="form-select @error('koleksi_museum_id') is-invalid @enderror" id="koleksi_museum_id" name="koleksi_museum_id" required>
                            <option value="">-- Pilih Koleksi --</option>
                            @foreach($koleksis as $koleksi)
                                <option value="{{ $koleksi->id }}" {{ (string) old('koleksi_museum_id', $perawatanKoleksi->koleksi_museum_id) === (string) $koleksi->id ? 'selected' : '' }}>
                                    {{ $koleksi->nama_koleksi }}{{ $koleksi->nomor_registrasi ? ' (' . $koleksi->nomor_registrasi . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('koleksi_museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_perawatan" class="form-label fw-bold"><i class="fas fa-calendar-alt text-info me-1"></i>Tanggal Perawatan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control @error('tanggal_perawatan') is-invalid @enderror" id="tanggal_perawatan" name="tanggal_perawatan" value="{{ old('tanggal_perawatan', $perawatanKoleksi->tanggal_perawatan?->format('Y-m-d')) }}" required>
                            @error('tanggal_perawatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="petugas" class="form-label fw-bold"><i class="fas fa-user-cog text-info me-1"></i>Petugas <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('petugas') is-invalid @enderror" id="petugas" name="petugas" value="{{ old('petugas', $perawatanKoleksi->petugas) }}" required>
                            @error('petugas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="jenis_perawatan" class="form-label fw-bold"><i class="fas fa-tools text-info me-1"></i>Jenis Perawatan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('jenis_perawatan') is-invalid @enderror" id="jenis_perawatan" name="jenis_perawatan" value="{{ old('jenis_perawatan', $perawatanKoleksi->jenis_perawatan) }}" required>
                        @error('jenis_perawatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="catatan" class="form-label fw-bold"><i class="fas fa-sticky-note text-info me-1"></i>Catatan</label>
                        <textarea class="form-control @error('catatan') is-invalid @enderror" id="catatan" name="catatan" rows="4" placeholder="Catatan tambahan mengenai kondisi koleksi atau proses perawatan (opsional)">{{ old('catatan', $perawatanKoleksi->catatan) }}</textarea>
                        @error('catatan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('perawatan-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-times me-1"></i>Batal</a>
                        <button type="submit" class="btn btn-warning"><i class="fas fa-save me-1"></i>Perbarui</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
