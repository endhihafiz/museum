@extends('layouts.app')

@section('title', 'Kategori Koleksi - Museum')
@section('breadcrumb', 'Kategori Koleksi')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-tags page-title-icon"></i>Kategori Koleksi</h2>
            <p class="text-muted mb-0">Kelola master data koleksi museum &mdash; total {{ $totalKategori }} kategori</p>
        </div>
        <div class="col-md-6 text-end">
            <a href="{{ route('kategori-koleksi.create') }}" class="btn btn-success">
                <i class="fas fa-plus me-2"></i>Tambah Kategori
            </a>
        </div>
    </div>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('kategori-koleksi.index') }}">
                <div class="input-group" style="max-width:420px">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori...">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($kategoris->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:6%">No</th>
                                <th style="width:49%">Nama Kategori</th>
                                <th style="width:25%">Jumlah Dipakai</th>
                                <th class="pe-4 text-center" style="width:20%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kategori)
                            <tr>
                                <td class="ps-4">{{ ($kategoris->currentPage()-1)*$kategoris->perPage()+$loop->iteration }}</td>
                                <td><strong>{{ $kategori->nama }}</strong></td>
                                <td><span class="badge bg-info">{{ $kategori->koleksi_museums_count }}</span></td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <a href="{{ route('kategori-koleksi.edit', $kategori) }}" class="btn btn-sm btn-warning" title="Edit"><i class="fas fa-edit"></i></a>
                                        <form action="{{ route('kategori-koleksi.destroy', $kategori) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">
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
                @if($kategoris->hasPages())
                    <div class="card-footer bg-white border-0 py-3">{{ $kategoris->links('pagination::bootstrap-5') }}</div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-tags', 'pesan' => 'Belum ada data kategori'])
                    @slot('aksi')
                        <a href="{{ route('kategori-koleksi.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Kategori Pertama</a>
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>
@endsection
