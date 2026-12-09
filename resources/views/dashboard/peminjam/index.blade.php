@extends('layouts.app')

@section('title', 'Data Peminjam - Museum')
@section('breadcrumb', 'Data Peminjam')

@push('styles')
<style>
    .summary-card {
        border-radius: 12px;
        padding: 1.25rem 1.5rem;
        color: white;
        position: relative;
        overflow: hidden;
        transition: all 0.25s ease;
    }
    .summary-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 24px rgba(0,0,0,0.12) !important;
    }
    .summary-card::before {
        content: "";
        position: absolute;
        top: -45%; right: -15%;
        width: 180px; height: 180px;
        background: rgba(255,255,255,0.08);
        border-radius: 50%;
    }
    .summary-value { font-size: 1.75rem; font-weight: 700; margin: 0.35rem 0; }
    .action-btn { padding: 0.35rem 0.75rem; font-size: 0.85rem; margin: 0 0.25rem; }
    .pagination { margin: 0; flex-wrap: wrap; gap: 0.5rem; }
    .pagination .page-link {
        border: 1px solid #dee2e6; border-radius: 6px;
        padding: 0.5rem 0.75rem; font-size: 0.9rem;
        color: #0d6efd; transition: all 0.2s ease;
    }
    .pagination .page-link:hover { color: #fff; background-color: #0d6efd; border-color: #0d6efd; transform: translateY(-2px); }
    .pagination .page-item.active .page-link { background-color: #0d6efd; border-color: #0d6efd; color: #fff; }
    .pagination-wrapper { display: flex; justify-content: center; align-items: center; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-users page-title-icon"></i>Data Peminjam</h2>
            <p class="text-muted mb-0">Kelola data peminjam museum yang terdaftar</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                    <a href="{{ route('peminjam.create') }}" class="btn btn-success">
                        <i class="fas fa-plus me-2"></i>Tambah Peminjam
                    </a>
            @endauth
        </div>
    </div>

    <!-- Stat Card -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #7c3aed, #5b21b6);">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="position-relative" style="z-index:1">
                        <div class="text-white-50">Total Peminjam</div>
                        <div class="summary-value">{{ $totalPeminjam }}</div>
                        <div class="small opacity-75">Terdaftar</div>
                    </div>
                    <i class="fas fa-user-friends fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari nama, email, no HP, alamat..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <a href="{{ route('peminjam.export', request()->only(['search'])) }}" class="btn btn-success w-100">
                        <i class="fas fa-file-excel me-1"></i>Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($peminjams->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:20%">Nama</th>
                                <th style="width:19%">Email</th>
                                <th style="width:13%">No HP</th>
                                <th style="width:16%">Instansi</th>
                                <th style="width:21%">Alamat</th>
                                <th class="pe-4 text-center" style="width:11%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjams as $peminjam)
                                <tr onclick="window.location='{{ route('peminjam.show', $peminjam) }}'" style="cursor:pointer">
                                    <td class="ps-4">{{ ($peminjams->currentPage()-1) * $peminjams->perPage() + $loop->iteration }}</td>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center"
                                                style="width:36px;height:36px;font-size:0.875rem;flex-shrink:0">
                                                {{ strtoupper(substr($peminjam->nama, 0, 2)) }}
                                            </div>
                                            <strong>{{ $peminjam->nama }}</strong>
                                        </div>
                                    </td>
                                    <td>{{ $peminjam->email ?? '-' }}</td>
                                    <td>{{ $peminjam->no_hp ?? '-' }}</td>
                                    <td>{{ $peminjam->instansi ?? '-' }}</td>
                                    <td><small class="text-muted">{{ Str::limit($peminjam->alamat, 50) ?? '-' }}</small></td>
                                    <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-center gap-1">
                                            @auth
                                                    <a href="{{ route('peminjam.edit', $peminjam) }}"
                                                        class="btn btn-sm btn-warning action-btn" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <button type="button" class="btn btn-sm btn-danger action-btn"
                                                        onclick="openDeleteModal('{{ route('peminjam.destroy', $peminjam) }}', '{{ $peminjam->nama }}')"
                                                        title="Hapus">
                                                        <i class="fas fa-trash"></i>
                                                    </button>
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(method_exists($peminjams, 'hasPages') && $peminjams->hasPages())
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $peminjams->firstItem() }}</strong> sampai
                                <strong>{{ $peminjams->lastItem() }}</strong>
                                dari <strong>{{ $peminjams->total() }}</strong> hasil
                            </div>
                            <nav class="pagination-wrapper">
                                {{ $peminjams->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-users', 'pesan' => 'Belum ada data peminjam'])
                    @slot('aksi')
                        @auth
                            <a href="{{ route('peminjam.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Peminjam Pertama
                            </a>
                        @endauth
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0 bg-danger bg-opacity-10">
                    <h5 class="modal-title fw-bold">
                        <i class="fas fa-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf
                    @method('DELETE')
                    <div class="modal-body">
                        <p class="mb-0">Apakah Anda yakin ingin menghapus data peminjam <strong id="deleteItemName"></strong>?</p>
                        <p class="text-muted small mt-2">Data yang dihapus tidak dapat dikembalikan. Riwayat peminjaman terkait mungkin juga terpengaruh.</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Hapus Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function searchTable() {
        const searchTerm = document.getElementById("searchInput").value.toLowerCase();
        const table = document.getElementById("dataTable");
        if (!table) return;
        table.querySelectorAll("tbody tr").forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(searchTerm) ? "" : "none";
        });
    }
    function changePerPage(val) {
        const params = new URLSearchParams(window.location.search);
        params.set('per_page', val);
        window.location.search = params.toString();
    }
    function openDeleteModal(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteItemName').textContent = name;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
