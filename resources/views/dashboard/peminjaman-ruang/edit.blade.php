@extends('layouts.app')

@section('title', 'Edit Peminjaman Ruang - Museum')
@section('breadcrumb', 'Edit Peminjaman Ruang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-edit page-title-icon"></i>Edit Peminjaman Ruang</h2>
                <p class="text-muted mb-0">Perbarui data peminjaman ruang</p>
            </div>
            <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-ruang.update', $peminjamanRuang) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <!-- Peminjam -->
                        <div class="col-md-6 mb-4">
                            <label for="peminjam_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Peminjam <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('peminjam_id') is-invalid @enderror"
                                id="peminjam_id" name="peminjam_id" required>
                                <option value="">-- Pilih Peminjam --</option>
                                @foreach($peminjams as $p)
                                    <option value="{{ $p->id }}"
                                        {{ old('peminjam_id', $peminjamanRuang->peminjam_id)==$p->id?'selected':'' }}>
                                        {{ $p->nama }}{{ $p->instansi ? ' — '.$p->instansi : '' }} {{ $p->no_hp ? '('.$p->no_hp.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peminjam_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Ruang -->
                        <div class="col-md-6 mb-4">
                            <label for="ruang_id" class="form-label fw-bold">
                                <i class="fas fa-door-open text-info me-1"></i>Ruang <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('ruang_id') is-invalid @enderror"
                                id="ruang_id" name="ruang_id" required>
                                <option value="">-- Pilih Ruang --</option>
                                @foreach($ruangs as $r)
                                    <option value="{{ $r->id }}"
                                        {{ old('ruang_id', $peminjamanRuang->ruang_id)==$r->id?'selected':'' }}>
                                        {{ $r->nama_ruang }} {{ $r->lokasi ? '('.$r->lokasi.')' : '' }}{{ $r->aktif ? '' : ' (Nonaktif)' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ruang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tanggal Pinjam -->
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_pinjam" class="form-label fw-bold">
                                <i class="fas fa-calendar text-danger me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                id="tanggal_pinjam" name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam', $peminjamanRuang->tanggal_pinjam?->format('Y-m-d')) }}"
                                required>
                            @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tanggal Kembali -->
                        <div class="col-md-4 mb-4">
                            <label for="tanggal_kembali" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Kembali (Jatuh Tempo)
                            </label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali', $peminjamanRuang->tanggal_kembali?->format('Y-m-d')) }}">
                            @if($peminjamanRuang->tanggal_kembali_aktual)
                                <div class="form-text">Tanggal kembali aktual: {{ $peminjamanRuang->tanggal_kembali_aktual->format('d F Y') }} (terisi otomatis)</div>
                            @endif
                            @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Status -->
                        <div class="col-md-4 mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-info-circle text-warning me-1"></i>Status
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status">
                                <option value="dipinjam"     {{ old('status',$peminjamanRuang->status)=='dipinjam'?'selected':'' }}>Dipinjam</option>
                                <option value="dikembalikan" {{ old('status',$peminjamanRuang->status)=='dikembalikan'?'selected':'' }}>Dikembalikan</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Dasar Peminjaman -->
                    <div class="mb-4">
                        <label for="dasar_peminjaman" class="form-label fw-bold">
                            <i class="fas fa-file-signature text-info me-1"></i>Dasar Peminjaman <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('dasar_peminjaman') is-invalid @enderror"
                            id="dasar_peminjaman" name="dasar_peminjaman" rows="3"
                            required>{{ old('dasar_peminjaman', $peminjamanRuang->dasar_peminjaman) }}</textarea>
                        @error('dasar_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-bold">
                            <i class="fas fa-sticky-note text-warning me-1"></i>Keterangan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                            id="keterangan" name="keterangan" rows="2">{{ old('keterangan', $peminjamanRuang->keterangan) }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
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

