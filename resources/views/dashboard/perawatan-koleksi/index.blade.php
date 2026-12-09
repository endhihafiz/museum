@extends('layouts.app')

@section('title', 'Perawatan Koleksi - Museum')
@section('breadcrumb', 'Perawatan Koleksi')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-tools page-title-icon"></i>Perawatan Koleksi</h2>
            <p class="text-muted mb-0">Kelola riwayat perawatan &amp; konservasi koleksi museum &mdash; total {{ $totalPerawatan }} catatan</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('perawatan-koleksi.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Tambah Perawatan
            </a>
        </div>
    </div>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('perawatan-koleksi.index') }}" class="d-flex flex-wrap gap-2 align-items-center">
                <div class="input-group" style="max-width:380px">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari jenis perawatan, petugas, koleksi...">
                </div>
                <select name="koleksi_museum_id" class="form-select" style="max-width:320px">
                    <option value="">Semua Koleksi</option>
                    @foreach($koleksis as $koleksi)
                        <option value="{{ $koleksi->id }}" {{ (string) request('koleksi_museum_id') === (string) $koleksi->id ? 'selected' : '' }}>
                            {{ $koleksi->nama_koleksi }}{{ $koleksi->nomor_registrasi ? ' (' . $koleksi->nomor_registrasi . ')' : '' }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn btn-outline-secondary">Filter</button>
                <a href="{{ route('perawatan-koleksi.export', request()->only(['koleksi_museum_id', 'search'])) }}" class="btn btn-success">
                    <i class="fas fa-file-excel me-1"></i>Export Excel
                </a>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($perawatans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:14%">Tanggal</th>
                                <th style="width:26%">Koleksi</th>
                                <th style="width:20%">Jenis Perawatan</th>
                                <th style="width:18%">Petugas</th>
                                <th class="pe-4 text-center" style="width:17%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($perawatans as $perawatan)
                            <tr>
                                <td class="ps-4">{{ ($perawatans->currentPage()-1)*$perawatans->perPage()+$loop->iteration }}</td>
                                <td>{{ $perawatan->tanggal_perawatan?->format('d M Y') }}</td>
                                <td>
                                    <strong>{{ $perawatan->koleksiMuseum?->nama_koleksi ?? '-' }}</strong>
                                    @if($perawatan->koleksiMuseum?->nomor_registrasi)
                                        <div class="text-muted small">{{ $perawatan->koleksiMuseum->nomor_registrasi }}</div>
                                    @endif
                                </td>
                                <td>{{ $perawatan->jenis_perawatan }}</td>
                                <td>{{ $perawatan->petugas }}</td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('perawatan-koleksi.show', $perawatan) }}" class="btn btn-sm btn-info text-white" title="Detail"><i class="fas fa-eye"></i></a>
                                        <a href="{{ route('perawatan-koleksi.edit', $perawatan) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('perawatan-koleksi.destroy', $perawatan) }}" method="POST" onsubmit="return confirm('Hapus catatan perawatan ini?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="fas fa-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($perawatans->hasPages())
                    <div class="card-footer bg-white border-0 py-3">{{ $perawatans->links('pagination::bootstrap-5') }}</div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-tools', 'pesan' => 'Belum ada data perawatan koleksi'])
                    @slot('aksi')
                        <a href="{{ route('perawatan-koleksi.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Perawatan Pertama</a>
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>
@endsection
