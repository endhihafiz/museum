@extends('layouts.app')

@section('title', 'Koleksi Museum - Museum')
@section('breadcrumb', 'Koleksi Museum')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
    .status-badge { font-size:.78rem; padding:.3em .7em; border-radius:20px; }
    .koleksi-thumb { width:56px; height:56px; object-fit:cover; border-radius:8px; }
    .koleksi-thumb-placeholder { width:56px; height:56px; border-radius:8px; background:#fef3c7; color:#92400e; display:flex; align-items:center; justify-content:center; font-size:1.25rem; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-monument page-title-icon"></i>Koleksi Museum</h2>
            <p class="text-muted mb-0">Kelola data koleksi benda museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth @if(auth()->user()->isAdmin())
                <a href="{{ route('koleksi-museum.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Koleksi
                </a>
            @endif @endauth
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#d97706,#92400e)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Total Koleksi</div>
                        <div class="summary-value">{{ $totalKoleksi }}</div>
                    </div>
                    <i class="fas fa-landmark fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#059669,#065f46)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Dipamerkan</div>
                        <div class="summary-value">{{ $dipamerkan }}</div>
                    </div>
                    <i class="fas fa-eye fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#dc2626,#991b1b)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Dipinjam</div>
                        <div class="summary-value">{{ $dipinjam }}</div>
                    </div>
                    <i class="fas fa-handshake fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#6366f1,#4338ca)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Disimpan</div>
                        <div class="summary-value">{{ $disimpan }}</div>
                    </div>
                    <i class="fas fa-archive fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-5">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari nama koleksi, kategori..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-3">
                    <form method="GET" action="{{ route('koleksi-museum.index') }}" id="filterForm">
                        <select class="form-select mb-2" name="kategori_id" onchange="document.getElementById('filterForm').submit()">
                            <option value="">-- Semua Kategori --</option>
                            @foreach($kategoriKoleksis as $kategori)
                                <option value="{{ $kategori->id }}" {{ request('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama }}</option>
                            @endforeach
                        </select>
                        <select class="form-select" name="status" onchange="document.getElementById('filterForm').submit()">
                            <option value="">-- Semua Status --</option>
                            <option value="dipamerkan" {{ request('status') == 'dipamerkan' ? 'selected' : '' }}>Dipamerkan</option>
                            <option value="dipinjam"   {{ request('status') == 'dipinjam'   ? 'selected' : '' }}>Dipinjam</option>
                            <option value="disimpan"   {{ request('status') == 'disimpan'   ? 'selected' : '' }}>Disimpan</option>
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
                <div class="col-md-2">
                    <a href="{{ route('koleksi-museum.export', request()->only(['search', 'kategori_id', 'status'])) }}" class="btn btn-success w-100">
                        <i class="fas fa-file-excel me-1"></i>Export Excel
                    </a>
                </div>
                @if(request('status') || request('kategori_id'))
                <div class="col-md-2">
                    <a href="{{ route('koleksi-museum.index') }}" class="btn btn-outline-secondary w-100">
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
            @if($koleksis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:4%">No</th>
                                <th style="width:8%">Foto</th>
                                <th style="width:21%">Nama Koleksi</th>
                                <th style="width:12%">Nomor Registrasi</th>
                                <th style="width:12%">Kategori</th>
                                <th style="width:6%">Tahun</th>
                                <th style="width:21%">Deskripsi</th>
                                <th style="width:8%">Status</th>
                                <th class="pe-4 text-center" style="width:8%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($koleksis as $koleksi)
                            <tr onclick="window.location='{{ route('koleksi-museum.show', $koleksi) }}'" style="cursor:pointer">
                                <td class="ps-4">{{ ($koleksis->currentPage()-1)*$koleksis->perPage()+$loop->iteration }}</td>
                                <td>
                                    @if($koleksi->foto)
                                        <img src="{{ asset('storage/' . $koleksi->foto) }}" alt="Foto {{ $koleksi->nama_koleksi }}" class="koleksi-thumb">
                                    @else
                                        <div class="koleksi-thumb-placeholder"><i class="fas fa-landmark"></i></div>
                                    @endif
                                </td>
                                <td><strong>{{ $koleksi->nama_koleksi }}</strong></td>
                                <td>{{ $koleksi->nomor_registrasi ?? '-' }}</td>
                                <td>{{ $koleksi->kategori?->nama ?? '-' }}</td>
                                <td>{{ $koleksi->tahun ?? '-' }}</td>
                                <td><small class="text-muted">{{ Str::limit($koleksi->deskripsi, 60) ?? '-' }}</small></td>
                                <td>
                                    @php
                                        $statusColor = match($koleksi->status) {
                                            'dipamerkan' => 'success',
                                            'dipinjam'   => 'danger',
                                            'disimpan'   => 'secondary',
                                            default      => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusColor }} status-badge">{{ ucfirst($koleksi->status) }}</span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1">
                                        @auth @if(auth()->user()->isAdmin())
                                            <a href="{{ route('koleksi-museum.edit', $koleksi) }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="openDeleteModal('{{ route('koleksi-museum.destroy', $koleksi) }}', '{{ $koleksi->nama_koleksi }}')"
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
                @if($koleksis->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $koleksis->firstItem() }}</strong> sampai
                                <strong>{{ $koleksis->lastItem() }}</strong> dari <strong>{{ $koleksis->total() }}</strong> koleksi
                            </div>
                            {{ $koleksis->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-monument', 'pesan' => 'Belum ada data koleksi museum'])
                    @slot('aksi')
                        @auth
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('koleksi-museum.create') }}" class="btn btn-primary btn-sm">
                                    <i class="fas fa-plus me-1"></i>Tambah Koleksi Pertama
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
                        <p>Hapus koleksi <strong id="deleteItemName"></strong>?</p>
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
