@extends('layouts.app')

@section('title', 'Data Ruang - Museum')
@section('breadcrumb', 'Data Ruang')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
    .status-badge { font-size:.78rem; padding:.3em .7em; border-radius:20px; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-door-open page-title-icon"></i>Data Ruang</h2>
            <p class="text-muted mb-0">Kelola data ruang yang tersedia di museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth @if(auth()->user()->isAdmin())
                <a href="{{ route('ruang.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Ruang
                </a>
            @endif @endauth
        </div>
    </div>

    <!-- Stat Card -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#0891b2,#0e7490)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Total Ruang</div>
                        <div class="summary-value">{{ $totalRuang }}</div>
                        <div class="small opacity-75">Tersedia</div>
                    </div>
                    <i class="fas fa-building fa-2x opacity-25"></i>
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
                            placeholder="Cari nama ruang, lokasi..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10/halaman</option>
                        <option value="25" {{ request('per_page')==25?'selected':'' }}>25/halaman</option>
                        <option value="50" {{ request('per_page')==50?'selected':'' }}>50/halaman</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($ruangs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:30%">Nama Ruang</th>
                                <th style="width:13%">Kapasitas</th>
                                <th style="width:22%">Lokasi</th>
                                <th style="width:15%">Status</th>
                                <th class="pe-4 text-center" style="width:15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ruangs as $ruang)
                            <tr onclick="window.location='{{ route('ruang.show', $ruang) }}'" style="cursor:pointer">
                                <td class="ps-4">{{ ($ruangs->currentPage()-1)*$ruangs->perPage()+$loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center"
                                            style="width:36px;height:36px;flex-shrink:0">
                                            <i class="fas fa-door-open" style="font-size:.85rem"></i>
                                        </div>
                                        <strong>{{ $ruang->nama_ruang }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($ruang->kapasitas)
                                        <span class="badge bg-info text-dark">{{ number_format($ruang->kapasitas) }} orang</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $ruang->lokasi ?? '-' }}</small></td>
                                <td>
                                    @php $statusRuang = $ruang->statusSaatIni(); @endphp
                                    <span class="badge bg-{{ $statusRuang['warna'] }}{{ $statusRuang['warna'] === 'warning' ? ' text-dark' : '' }} status-badge">{{ $statusRuang['label'] }}</span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1">
                                        @auth @if(auth()->user()->isAdmin())
                                            <a href="{{ route('ruang.edit', $ruang) }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="openDeleteModal('{{ route('ruang.destroy', $ruang) }}', '{{ $ruang->nama_ruang }}')"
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
                @if($ruangs->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $ruangs->firstItem() }}</strong> sampai
                                <strong>{{ $ruangs->lastItem() }}</strong> dari <strong>{{ $ruangs->total() }}</strong> ruang
                            </div>
                            {{ $ruangs->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-door-open', 'pesan' => 'Belum ada data ruang'])
                    @slot('aksi')
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('ruang.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Tambah Ruang Pertama
                                </a>
                            @endif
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
                    <h5 class="modal-title fw-bold"><i class="fas fa-exclamation-triangle text-danger me-2"></i>Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <div class="modal-body">
                        <p>Hapus ruang <strong id="deleteItemName"></strong>?</p>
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

