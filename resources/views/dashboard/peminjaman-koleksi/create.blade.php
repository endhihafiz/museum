@extends('layouts.app')

@section('title', 'Tambah Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Tambah Peminjaman Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2"><i class="fas fa-plus-circle text-primary me-2"></i>Tambah Peminjaman Koleksi</h2>
                <p class="text-muted mb-0">Catat peminjaman koleksi museum</p>
            </div>
            <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-koleksi.store') }}" method="POST">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="pengunjung_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Pengunjung (Peminjam) <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('pengunjung_id') is-invalid @enderror"
                                id="pengunjung_id" name="pengunjung_id" required>
                                <option value="">-- Pilih Pengunjung --</option>
                                @foreach($pengunjungs as $p)
                                    <option value="{{ $p->id }}" {{ old('pengunjung_id')==$p->id?'selected':'' }}>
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
                                    <option value="{{ $k->id }}" {{ old('koleksi_museum_id')==$k->id?'selected':'' }}>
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
                                id="nomor_regis" name="nomor_regis" value="{{ old('nomor_regis') }}"
                                placeholder="Nomor registrasi (opsional)">
                            @error('nomor_regis') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_peminjaman" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror"
                                id="tanggal_peminjaman" name="tanggal_peminjaman"
                                value="{{ old('tanggal_peminjaman', date('Y-m-d')) }}" required>
                            @error('tanggal_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_pengembalian" class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-warning me-1"></i>Tanggal Pengembalian
                            </label>
                            <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror"
                                id="tanggal_pengembalian" name="tanggal_pengembalian"
                                value="{{ old('tanggal_pengembalian') }}">
                            <div class="form-text">Isi jika sudah dikembalikan.</div>
                            @error('tanggal_pengembalian') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="status" class="form-label fw-bold">
                            <i class="fas fa-info-circle text-danger me-1"></i>Status
                        </label>
                        <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                            <option value="dipinjam"     {{ old('status','dipinjam')=='dipinjam'?'selected':'' }}>Dipinjam</option>
                            <option value="dikembalikan" {{ old('status')=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
