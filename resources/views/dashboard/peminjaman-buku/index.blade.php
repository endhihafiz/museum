@extends('layouts.app')

@section('title', 'Peminjaman Buku - Museum')
@section('breadcrumb', 'Peminjaman Buku')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
</style>
@endpush

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2"><i class="fas fa-book-open text-success me-2"></i>Peminjaman Buku</h2>
            <p class="text-muted mb-0">Kelola data peminjaman buku perpustakaan museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth @if(auth()->user()->isAdmin())
                <a href="{{ route('peminjaman-buku.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Peminjaman
                </a>
            @endif @endauth
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#059669,#065f46)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Total</div>
                        <div class="summary-value">{{ $totalPeminjaman }}</div>
                    </div>
                    <i class="fas fa-book fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#d97706,#92400e)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Sedang Dipinjam</div>
                        <div class="summary-value">{{ $sedangDipinjam }}</div>
                    </div>
                    <i class="fas fa-clock fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#2563eb,#1e40af)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Sudah Kembali</div>
                        <div class="summary-value">{{ $sudahKembali }}</div>
                    </div>
                    <i class="fas fa-check-circle fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Bulan Ini</div>
                        <div class="summary-value">{{ $bulanIni }}</div>
                    </div>
                    <i class="fas fa-calendar fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari pengunjung, judul buku..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-3">
                    <form method="GET" action="{{ route('peminjaman-buku.index') }}" id="statusForm">
                        <select class="form-select" name="status" onchange="document.getElementById('statusForm').submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="dipinjam"      {{ request('status')=='dipinjam'?'selected':'' }}>Sedang Dipinjam</option>
                            <option value="dikembalikan"  {{ request('status')=='dikembalikan'?'selected':'' }}>Sudah Dikembalikan</option>
                        </select>
                    </form>
                </div>
                <div class="col-md-2">
                    <select class="form-select" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10/halaman</option>
                        <option value="25" {{ request('per_page')==25?'selected':'' }}>25/halaman</option>
                        <option value="50" {{ request('per_page')==50?'selected':'' }}>50/halaman</option>
                    </select>
                </div>
                @if(request('status'))
                <div class="col-md-2">
                    <a href="{{ route('peminjaman-buku.index') }}" class="btn btn-outline-secondary w-100">
                        <i class="fas fa-undo me-1"></i>Reset
                    </a>
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($peminjamans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:22%">Pengunjung</th>
                                <th style="width:25%">Judul Buku</th>
                                <th style="width:13%">Tgl Pinjam</th>
                                <th style="width:13%">Tgl Kembali</th>
                                <th style="width:10%">Status</th>
                                <th class="pe-4 text-center" style="width:12%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $peminjaman)
                            <tr onclick="window.location='{{ route('peminjaman-buku.show', $peminjaman) }}'" style="cursor:pointer">
                                <td class="ps-4">{{ ($peminjamans->currentPage()-1)*$peminjamans->perPage()+$loop->iteration }}</td>
                                <td>
                                    <div class="fw-bold">{{ $peminjaman->pengunjung?->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $peminjaman->pengunjung?->no_hp ?? '' }}</small>
                                </td>
                                <td>
                                    <div>{{ $peminjaman->koleksiBuku?->judul ?? '-' }}</div>
                                    <small class="text-muted">{{ $peminjaman->koleksiBuku?->penulis ?? '' }}</small>
                                </td>
                                <td>{{ $peminjaman->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                                <td>
                                    @if($peminjaman->tanggal_kembali)
                                        {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $peminjaman->status=='dikembalikan'?'success':'warning text-dark' }}">
                                        {{ $peminjaman->status=='dikembalikan' ? 'Dikembalikan' : 'Dipinjam' }}
                                    </span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1">
                                        @auth @if(auth()->user()->isAdmin())
                                            <a href="{{ route('peminjaman-buku.edit', $peminjaman) }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="openDeleteModal('{{ route('peminjaman-buku.destroy', $peminjaman) }}', '{{ $peminjaman->pengunjung?->nama }}')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @endif @endauth
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($peminjamans->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $peminjamans->firstItem() }}</strong> sampai
                                <strong>{{ $peminjamans->lastItem() }}</strong> dari <strong>{{ $peminjamans->total() }}</strong> data
                            </div>
                            {{ $peminjamans->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                <div class="text-center py-5">
                    <i class="fas fa-book-open text-muted fa-3x mb-3"></i>
                    <p class="text-muted">Belum ada data peminjaman buku</p>
                    @auth @if(auth()->user()->isAdmin())
                        <a href="{{ route('peminjaman-buku.create') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>Tambah Peminjaman Pertama
                        </a>
                    @endif @endauth
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0 bg-danger bg-opacity-10">
                    <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <div class="modal-body">
                        <p>Hapus data peminjaman buku dari <strong id="deleteItemName"></strong>?</p>
                        <p class="text-muted small">Data yang dihapus tidak dapat dikembalikan.</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger"><i class="fas fa-trash me-1"></i>Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function searchTable() {
        const s = document.getElementById("searchInput").value.toLowerCase();
        document.querySelectorAll("#dataTable tbody tr").forEach(r => {
            r.style.display = r.textContent.toLowerCase().includes(s) ? "" : "none";
        });
    }
    function changePerPage(val) {
        const p = new URLSearchParams(window.location.search);
        p.set('per_page', val); window.location.search = p.toString();
    }
    function openDeleteModal(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteItemName').textContent = name;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
