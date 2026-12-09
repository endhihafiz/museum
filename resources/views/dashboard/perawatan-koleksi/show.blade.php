@extends('layouts.app')

@section('title', 'Detail Perawatan Koleksi - Museum')
@section('breadcrumb', 'Detail Perawatan Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-tools page-title-icon"></i>Detail Perawatan Koleksi</h2>
                <p class="text-muted mb-0">Rincian catatan perawatan / konservasi koleksi museum</p>
            </div>
            <a href="{{ route('perawatan-koleksi.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left me-2"></i>Kembali</a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Koleksi</div>
                    <div class="col-md-8">
                        @if($perawatanKoleksi->koleksiMuseum)
                            {{ $perawatanKoleksi->koleksiMuseum->nama_koleksi }}
                            @if($perawatanKoleksi->koleksiMuseum->nomor_registrasi)
                                <span class="text-muted">({{ $perawatanKoleksi->koleksiMuseum->nomor_registrasi }})</span>
                            @endif
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Tanggal Perawatan</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->tanggal_perawatan?->format('d M Y') }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Jenis Perawatan</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->jenis_perawatan }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Petugas</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->petugas }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Catatan</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->catatan ?? '-' }}</div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold text-muted">Dibuat</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="row">
                    <div class="col-md-4 fw-bold text-muted">Diperbarui</div>
                    <div class="col-md-8">{{ $perawatanKoleksi->updated_at->format('d M Y H:i') }}</div>
                </div>
                <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                    <a href="{{ route('perawatan-koleksi.edit', $perawatanKoleksi) }}" class="btn btn-warning"><i class="fas fa-edit me-1"></i>Edit</a>
                    <form action="{{ route('perawatan-koleksi.destroy', $perawatanKoleksi) }}" method="POST" onsubmit="return confirm('Hapus catatan perawatan ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
