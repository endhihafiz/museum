@extends('layouts.app')

@section('title', 'Edit Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Edit Peminjaman Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2"><i class="fas fa-edit text-warning me-2"></i>Edit Peminjaman Koleksi</h2>
                <p class="text-muted mb-0">Perbarui data peminjaman koleksi</p>
            </div>
            <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-koleksi.update', $peminjamanKoleksi) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="pengunjung_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Pengunjung (Peminjam) <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('pengunjung_id') is-invalid @enderror"
                                id="pengunjung_id" name="pengunjung_id" required>
                                <option value="">-- Pilih Pengunjung --</option>
                                @foreach($pengunjungs as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('pengunjung_id', $peminjamanKoleksi->pengunjung_id)==$p->id?'selected':'' }}>
                                        {{ $p->nama }} {{ $p->no_hp ? '('.$p->no_hp.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('pengunjung_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="koleksi_museum_id" class="form-label fw-bold">
                                <i class="fas fa-landmark text-warning me-1"></i>Koleksi Museum <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('koleksi_museum_id') is-invalid @enderror"
                                id="koleksi_museum_id" name="koleksi_museum_id" required>
                                <option value="">-- Pilih Koleksi --</option>
                                @foreach($koleksiMuseums as $k)
                                    <option value="{{ $k->id }}"
                                        {{ old('koleksi_museum_id', $peminjamanKoleksi->koleksi_museum_id)==$k->id?'selected':'' }}>
                                        {{ $k->nama_koleksi }} {{ $k->kategori ? '('.$k->kategori.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('koleksi_museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-4">
                            <label for="nomor_regis" class="form-label fw-bold">
                                <i class="fas fa-hashtag text-info me-1"></i>Nomor Registrasi
                            </label>
                            <input type="text" class="form-control @error('nomor_regis') is-invalid @enderror"
                                id="nomor_regis" name="nomor_regis"
                                value="{{ old('nomor_regis', $peminjamanKoleksi->nomor_regis) }}">
                            @error('nomor_regis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_peminjaman" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror"
                                id="tanggal_peminjaman" name="tanggal_peminjaman"
                                value="{{ old('tanggal_peminjaman', $peminjamanKoleksi->tanggal_peminjaman?->format('Y-m-d')) }}" required>
                            @error('tanggal_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_pengembalian" class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-warning me-1"></i>Tanggal Pengembalian
                            </label>
                            <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                                id="tanggal_pengembalian" name="tanggal_pengembalian"
                                value="{{ old('tanggal_pengembalian', $peminjamanKoleksi->tanggal_pengembalian?->format('Y-m-d')) }}">
                            <div class="form-text">Isi ketika koleksi dikembalikan.</div>
                            @error('tanggal_pengembalian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">
                            <i class="fas fa-info-circle text-danger me-1"></i>Status
                        </label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="dipinjam"     {{ old('status', $peminjamanKoleksi->status)=='dipinjam'?'selected':'' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ old('status', $peminjamanKoleksi->status)=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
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
