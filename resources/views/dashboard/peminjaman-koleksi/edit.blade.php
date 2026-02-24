@extends('layouts.app')

@section('title', 'Edit Peminjaman Koleksi - Museum')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2">Edit Peminjaman Koleksi</h2>
            <p class="text-muted mb-0">Ubah data peminjaman koleksi</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <form action="{{ route('peminjaman-koleksi.update', $peminjamanKoleksi) }}" method="POST">
                @csrf
                @method('PUT')
                
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="peminjam" class="form-label fw-bold">Nama Peminjam <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('peminjam') is-invalid @enderror" 
                            id="peminjam" name="peminjam" value="{{ old('peminjam', $peminjamanKoleksi->peminjam) }}" required>
                        @error('peminjam')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nama_koleksi" class="form-label fw-bold">Nama Koleksi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama_koleksi') is-invalid @enderror" 
                            id="nama_koleksi" name="nama_koleksi" value="{{ old('nama_koleksi', $peminjamanKoleksi->nama_koleksi) }}" required>
                        @error('nama_koleksi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="nomor_regis" class="form-label fw-bold">Nomor Registrasi <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nomor_regis') is-invalid @enderror" 
                            id="nomor_regis" name="nomor_regis" value="{{ old('nomor_regis', $peminjamanKoleksi->nomor_regis) }}" required>
                        @error('nomor_regis')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_peminjaman" class="form-label fw-bold">Tanggal Peminjaman <span class="text-danger">*</span></label>
                        <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror" 
                            id="tanggal_peminjaman" name="tanggal_peminjaman" 
                            value="{{ old('tanggal_peminjaman', $peminjamanKoleksi->tanggal_peminjaman ? \Carbon\Carbon::parse($peminjamanKoleksi->tanggal_peminjaman)->format('Y-m-d') : '') }}" required>
                        @error('tanggal_peminjaman')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="tanggal_pengembalian" class="form-label fw-bold">Tanggal Pengembalian</label>
                        <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror" 
                            id="tanggal_pengembalian" name="tanggal_pengembalian" 
                            value="{{ old('tanggal_pengembalian', $peminjamanKoleksi->tanggal_pengembalian ? \Carbon\Carbon::parse($peminjamanKoleksi->tanggal_pengembalian)->format('Y-m-d') : '') }}">
                        <div class="form-text">Isi ketika koleksi dikembalikan.</div>
                        @error('tanggal_pengembalian')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" class="btn btn-primary px-4">
                        <i class="fas fa-save me-2"></i>Perbarui Data
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
