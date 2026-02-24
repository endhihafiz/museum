@extends('layouts.app')

@section('title', 'Peminjaman Koleksi - Museum')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2">Peminjaman Koleksi</h2>
            <p class="text-muted mb-0">Kelola data peminjaman koleksi museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                @if (auth()->user()->isAdmin())
                    <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-2"></i>Import Excel
                    </button>
                    <a href="{{ route('peminjaman-koleksi.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Tambah Peminjaman Baru
                    </a>
                @endif
            @endauth
        </div>
    </div>

    <!-- Filter & Search Section -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('peminjaman-koleksi.index') }}">
                @if (request('start_date'))
                    <input type="hidden" name="start_date" value="{{ request('start_date') }}">
                @endif
                @if (request('end_date'))
                    <input type="hidden" name="end_date" value="{{ request('end_date') }}">
                @endif
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="input-group">
                            <span class="input-group-text bg-white">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" class="form-control border-start-0" name="search" 
                                placeholder="Cari peminjam, koleksi, no regis..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">Cari</button>
                    </div>
                    @if(request()->has('search') || request()->has('start_date') || request()->has('end_date'))
                        <div class="col-md-2">
                            <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-outline-secondary w-100">Reset</a>
                        </div>
                    @endif
                    <div class="col-md-auto ms-auto text-end">
                        <div class="d-inline-flex gap-2">
                            <button type="button" class="btn btn-primary position-relative" data-bs-toggle="modal" data-bs-target="#filterModal">
                                <i class="fas fa-filter me-1"></i>Filter Periode
                                @if (request('start_date') || request('end_date'))
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                                        {{ (request('start_date') ? 1 : 0) + (request('end_date') ? 1 : 0) }}
                                    </span>
                                @endif
                            </button>
                            <a href="{{ route('peminjaman-koleksi.export', request()->only(['start_date', 'end_date', 'search'])) }}"
                                class="btn btn-success">
                                <i class="fas fa-file-excel me-1"></i>Export Excel
                            </a>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if ($peminjamans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Peminjam</th>
                                <th>Nama Koleksi</th>
                                <th>Nomor Regis</th>
                                <th>Tanggal Peminjaman</th>
                                <th>Tanggal Pengembalian</th>
                                <th class="text-center pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($peminjamans as $peminjaman)
                                <tr>
                                    <td class="ps-4">
                                        {{ ($peminjamans->currentPage() - 1) * $peminjamans->perPage() + $loop->iteration }}
                                    </td>
                                    <td>{{ $peminjaman->peminjam }}</td>
                                    <td>{{ $peminjaman->nama_koleksi }}</td>
                                    <td>{{ $peminjaman->nomor_regis }}</td>
                                    <td>{{ \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M Y') }}</td>
                                    <td>
                                        @if($peminjaman->tanggal_pengembalian)
                                            <span class="badge bg-success">
                                                {{ \Carbon\Carbon::parse($peminjaman->tanggal_pengembalian)->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="badge bg-warning text-dark">Belum Dikembalikan</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        <div class="d-flex justify-content-center gap-2">
                                            @auth
                                                @if (auth()->user()->isAdmin())
                                                    <a href="{{ route('peminjaman-koleksi.edit', $peminjaman) }}"
                                                        class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger"
                                                        onclick="openDeleteModal('{{ route('peminjaman-koleksi.destroy', $peminjaman) }}')"
                                                        title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                                @endif
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($peminjamans->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-center">
                            {{ $peminjamans->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-box-open text-muted fa-3x mb-3"></i>
                    <p class="text-muted">Belum ada data peminjaman koleksi</p>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('peminjaman-koleksi.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Peminjaman Pertama
                            </a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Filter -->
    <div class="modal fade" id="filterModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Filter Periode</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('peminjaman-koleksi.index') }}" method="GET">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Dari Tanggal</label>
                            <input type="date" class="form-control" name="start_date"
                                value="{{ request('start_date') }}">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Sampai Tanggal</label>
                            <input type="date" class="form-control" name="end_date"
                                value="{{ request('end_date') }}">
                        </div>

                        @if (request('search'))
                            <input type="hidden" name="search" value="{{ request('search') }}">
                        @endif
                    </div>
                    <div class="modal-footer border-0">
                        <a href="{{ route('peminjaman-koleksi.index', request()->only(['search'])) }}" class="btn btn-light">
                            <i class="fas fa-undo me-1"></i>Reset
                        </a>
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-check me-1"></i>Terapkan Filter
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Import -->
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Import Data Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('peminjaman-koleksi.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Pastikan file Excel memiliki kolom: <strong>Peminjam, Nama Koleksi, Nomor Regis, Tanggal Peminjaman</strong>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih File Excel</label>
                            <input type="file" class="form-control" name="file" required accept=".xlsx, .xls, .csv">
                        </div>
                        <div class="text-center">
                            <a href="{{ route('peminjaman-koleksi.template') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Download Template
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-1"></i>Import Sekarang
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data peminjaman ini?</p>
                </div>
                <div class="modal-footer">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function openDeleteModal(action) {
            document.getElementById('deleteForm').action = action;
            new bootstrap.Modal(document.getElementById('deleteModal')).show();
        }
    </script>
@endpush
