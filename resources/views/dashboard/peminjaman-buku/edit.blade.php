@extends('layouts.app')

@section('title', 'Edit Peminjaman Buku - Museum')
@section('breadcrumb', 'Edit Peminjaman Buku')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2"><i class="fas fa-edit text-warning me-2"></i>Edit Peminjaman Buku</h2>
                <p class="text-muted mb-0">Perbarui data peminjaman buku</p>
            </div>
            <a href="{{ route('peminjaman-buku.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-buku.update', $peminjamanBuku) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="pengunjung_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Pengunjung <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('pengunjung_id') is-invalid @enderror"
                                id="pengunjung_id" name="pengunjung_id" required>
                                <option value="">-- Pilih Pengunjung --</option>
                                @foreach($pengunjungs as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('pengunjung_id', $peminjamanBuku->pengunjung_id)==$p->id?'selected':'' }}>
                                        {{ $p->nama }} {{ $p->no_hp ? '('.$p->no_hp.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pengunjung_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="koleksi_buku_id" class="form-label fw-bold">
                                <i class="fas fa-book text-success me-1"></i>Buku <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('koleksi_buku_id') is-invalid @enderror"
                                id="koleksi_buku_id" name="koleksi_buku_id" required>
                                <option value="">-- Pilih Buku --</option>
                                @foreach($koleksiBukus as $b)
                                    <option value="{{ $b->id }}"
                                        {{ old('koleksi_buku_id', $peminjamanBuku->koleksi_buku_id)==$b->id?'selected':'' }}>
                                        {{ $b->judul }} — {{ $b->penulis }}
                                    </option>
                                @endforeach
                            </select>
                            @error('koleksi_buku_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_pinjam" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-info me-1"></i>Tanggal Pinjam <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                id="tanggal_pinjam" name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam', $peminjamanBuku->tanggal_pinjam?->format('Y-m-d')) }}" required>
                            @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_kembali" class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-warning me-1"></i>Tanggal Kembali
                            </label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', $peminjamanBuku->tanggal_kembali?->format('Y-m-d')) }}">
                            @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-info-circle text-danger me-1"></i>Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror"
                                id="status" name="status" required>
                                <option value="dipinjam"     {{ old('status', $peminjamanBuku->status)=='dipinjam'?'selected':'' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ old('status', $peminjamanBuku->status)=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-buku.index') }}" class="btn btn-secondary">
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
