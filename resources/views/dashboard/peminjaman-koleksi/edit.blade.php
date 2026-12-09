@extends('layouts.app')

@section('title', 'Edit Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Edit Peminjaman Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-edit page-title-icon"></i>Edit Peminjaman Koleksi</h2>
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
                            <label for="peminjam_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Peminjam <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('peminjam_id') is-invalid @enderror"
                                id="peminjam_id" name="peminjam_id" required>
                                <option value="">-- Pilih Peminjam --</option>
                                @foreach($peminjams as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('peminjam_id', $peminjamanKoleksi->peminjam_id)==$p->id?'selected':'' }}>
                                        {{ $p->nama }}{{ $p->instansi ? ' — '.$p->instansi : '' }} {{ $p->no_hp ? '('.$p->no_hp.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peminjam_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
                                        {{ $k->nama_koleksi }}{{ $k->nomor_registrasi ? ' — No. Reg: '.$k->nomor_registrasi : '' }} {{ $k->kategori ? '('.$k->kategori->nama.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('koleksi_museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_peminjaman" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror"
                                id="tanggal_peminjaman" name="tanggal_peminjaman"
                                value="{{ old('tanggal_peminjaman', $peminjamanKoleksi->tanggal_peminjaman?->format('Y-m-d')) }}" required>
                            @error('tanggal_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_kembali" class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-warning me-1"></i>Tanggal Kembali (Jatuh Tempo)
                            </label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', $peminjamanKoleksi->tanggal_kembali?->format('Y-m-d')) }}">
                            @if($peminjamanKoleksi->tanggal_kembali_aktual)
                                <div class="form-text">Tanggal kembali aktual: {{ $peminjamanKoleksi->tanggal_kembali_aktual->format('d F Y') }} (terisi otomatis)</div>
                            @endif
                            <div class="form-text">Isi ketika koleksi dikembalikan.</div>
                            @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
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
