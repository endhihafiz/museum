@extends('layouts.app')

@section('title', 'Peminjaman Ruang - Museum')
@section('breadcrumb', 'Peminjaman Ruang')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
    .pagination { margin:0; flex-wrap:wrap; gap:.5rem; }
    .pagination .page-link { border:1px solid #ddd0b8; border-radius:6px; padding:.5rem .75rem; font-size:.9rem; color:#0e7a55; transition:all .2s ease; }
    .pagination .page-link:hover { color:#fff; background-color:#0c2b21; border-color:#0c2b21; transform:translateY(-2px); }
    .pagination .page-item.active .page-link { background-color:#0c2b21; border-color:#0c2b21; color:#fff; }
    .pagination-wrapper { display:flex; justify-content:center; align-items:center; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <x-page-header icon="fa-building" title="Peminjaman Ruang">
        Kelola data peminjaman ruang museum
        <x-slot:actions>
            @auth
                <x-excel-menu class="me-2" import-target="#importModal"
                    :export-url="route('peminjaman-ruang.export', array_merge(request()->only(['start_date', 'end_date']), ['tab' => $tab]))"
                    :template-url="route('peminjaman-ruang.template')" />
                <a href="{{ route('peminjaman-ruang.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Data Peminjaman
                </a>
            @endauth
        </x-slot:actions>
    </x-page-header>

    <!-- Stat Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#0c2b21,#0e7a55)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Total Peminjaman</div>
                        <div class="summary-value">{{ $totalPeminjaman }}</div>
                        <div class="small opacity-75">Tercatat</div>
                    </div>
                    <i class="fas fa-building fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#6f5b45,#8a755a)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Bulan Ini</div>
                        <div class="summary-value">{{ $bulanIniCount }}</div>
                    </div>
                    <i class="fas fa-calendar fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#92400e,#b45309)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Minggu Ini</div>
                        <div class="summary-value">{{ $mingguIniCount }}</div>
                    </div>
                    <i class="fas fa-calendar-week fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#0e7a55,#12b981)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Hari Ini</div>
                        <div class="summary-value">{{ $hariIniCount }}</div>
                    </div>
                    <i class="fas fa-calendar-day fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar & Filter Periode (satu panel) -->
    @php
        $queryTambahan = array_filter(['per_page' => request('per_page'), 'sort' => request('sort'), 'tab' => $tab !== 'semua' ? $tab : null], fn($v) => $v !== null && $v !== '');
    @endphp
    <x-filter-periode route="peminjaman-ruang" :tab="$tab" :query="$queryTambahan" search-placeholder="Cari nama peminjam / dasar / keterangan...">
        <x-slot:form-extra>
            @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
            @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
            @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
        </x-slot:form-extra>
        <x-slot:toolbar-extra>
            <select class="form-select" style="width: auto;" id="perPageSelect" onchange="changePerPage(this.value)">
                <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10 per halaman</option>
                <option value="25" {{ request('per_page')==25?'selected':'' }}>25 per halaman</option>
                <option value="50" {{ request('per_page')==50?'selected':'' }}>50 per halaman</option>
                <option value="100" {{ request('per_page')==100?'selected':'' }}>100 per halaman</option>
            </select>
        </x-slot:toolbar-extra>
    </x-filter-periode>

    <!-- Tab Status Peminjaman -->
    <x-peminjaman-tabs route="peminjaman-ruang.index" :tab="$tab" :jumlah-terlambat="$jumlahTerlambat" />

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($peminjaman->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:14%">
                                    <a href="{{ request()->fullUrlWithQuery(['sort'=>request('sort')=='asc'?'desc':'asc']) }}"
                                        class="text-decoration-none text-dark d-flex align-items-center gap-1">
                                        Tgl Pinjam
                                        @if(request('sort')=='asc') <i class="fas fa-sort-up"></i>
                                        @elseif(request('sort')=='desc') <i class="fas fa-sort-down"></i>
                                        @else <i class="fas fa-sort text-muted opacity-25"></i>
                                        @endif
                                    </a>
                                </th>
                                <th style="width:18%">Peminjam</th>
                                <th style="width:15%">Ruang</th>
                                <th style="width:22%">Dasar Peminjaman</th>
                                <th style="width:10%">Status</th>
                                <th class="pe-4 text-center" style="width:22%;min-width:300px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjaman as $item)
                                <tr onclick="window.location='{{ route('peminjaman-ruang.show', $item) }}'" style="cursor:pointer">
                                    <td class="ps-4">
                                        {{ ($peminjaman->currentPage()-1)*$peminjaman->perPage()+$loop->iteration }}
                                    </td>
                                    <td><strong>{{ $item->tanggal_pinjam?->format('d/m/Y') }}</strong></td>
                                    <td>
                                        <div class="fw-bold">{{ $item->peminjam?->nama ?? $item->nama_peminjam ?? '-' }}</div>
                                        <small class="text-muted">{{ $item->peminjam?->no_hp ?? '' }}</small>
                                    </td>
                                    <td>
                                        @if($item->ruang)
                                            <span class="badge badge-tema-netral">{{ $item->ruang->nama_ruang }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($item->dasar_peminjaman, 50) ?? '-' }}</td>
                                    <td>
                                        <span class="badge {{ $item->status=='dikembalikan' ? 'badge-tema-positif' : 'badge-tema-peringatan' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                        @if($item->tanggal_kembali_aktual)
                                            <div><small class="text-muted">Kembali: {{ $item->tanggal_kembali_aktual->format('d M Y') }}</small></div>
                                        @endif
                                        <x-badge-terlambat :hari="$item->hariTerlambat()" />
                                    </td>
                                    <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                                            @auth
                                                @if($item->status !== 'dikembalikan')
                                                    <button type="button" class="btn btn-aksi btn-aksi-kembalikan"
                                                        data-kembalikan-trigger data-kembalikan-action="{{ route('peminjaman-ruang.kembalikan', $item) }}" data-kembalikan-name="peminjaman ruang {{ $item->ruang?->nama_ruang }} atas nama {{ $item->peminjam?->nama ?? $item->nama_peminjam }}"
                                                        title="Kembalikan">
                                                        <i class="fas fa-rotate-left"></i> Kembalikan
                                                    </button>
                                                @endif
                                                <a href="{{ route('peminjaman-ruang.edit', $item) }}"
                                                    class="btn btn-aksi btn-aksi-edit" title="Edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-aksi btn-aksi-hapus"
                                                    data-delete-trigger data-delete-action="{{ route('peminjaman-ruang.destroy', $item) }}" data-delete-name="data peminjaman ruang atas nama {{ $item->peminjam?->nama ?? $item->nama_peminjam }}"
                                                    title="Hapus">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </button>
                                            @endauth
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if(method_exists($peminjaman,'hasPages') && $peminjaman->hasPages())
                    <div class="card-footer bg-white border-0">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $peminjaman->firstItem() }}</strong> sampai
                                <strong>{{ $peminjaman->lastItem() }}</strong>
                                dari <strong>{{ $peminjaman->total() }}</strong> hasil
                            </div>
                            <nav class="pagination-wrapper">
                                {{ $peminjaman->links('pagination::bootstrap-5') }}
                            </nav>
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-building', 'pesan' => $tab === 'aktif' ? 'Tidak ada peminjaman ruang yang sedang berjalan' : ($tab === 'riwayat' ? 'Belum ada riwayat pengembalian peminjaman ruang' : 'Belum ada data peminjaman ruang')])
                    @slot('aksi')
                        @auth
                            <a href="{{ route('peminjaman-ruang.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Data Pertama
                            </a>
                        @endauth
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>

    <!-- Modal Import -->
    <div class="modal fade" id="importModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0"><h5 class="modal-title fw-bold">Import Data Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('peminjaman-ruang.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Pastikan file Excel memiliki kolom: <strong>Nama Peminjam, Tanggal Peminjaman, Dasar Peminjaman, Keterangan</strong>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih File Excel</label>
                            <input type="file" class="form-control" name="file" required accept=".xlsx,.xls,.csv">
                        </div>
                        <div class="text-center">
                            <a href="{{ route('peminjaman-ruang.template') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Unduh Template
                            </a>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Import</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->

    <!-- Modal Konfirmasi Kembalikan (satu klik dari baris tabel) -->
    <div class="modal fade" id="kembalikanModal" tabindex="-1" aria-labelledby="kembalikanModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0" style="background:#e6f6ef">
                    <h5 class="modal-title fw-bold" id="kembalikanModalLabel" style="color:#0e7a55">
                        <i class="fas fa-rotate-left me-2"></i>Konfirmasi Pengembalian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="kembalikanForm" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="modal-body">
                        <p class="mb-2">Tandai <strong id="kembalikanItemName"></strong> sebagai <strong>dikembalikan</strong>?</p>
                        <p class="text-muted small mb-0">Tanggal kembali aktual akan diisi hari ini ({{ now()->format('d/m/Y') }}).</p>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary rounded-pill" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Batal
                        </button>
                        <button type="submit" class="btn rounded-pill text-white" style="background:#0e7a55">
                            <i class="fas fa-check me-1"></i>Ya, Kembalikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="{{ asset('js/tab-scroll.js') }}"></script>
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

    // Tombol Kembalikan satu klik: isi action + nama item ke modal konfirmasi
    document.querySelectorAll('[data-kembalikan-trigger]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            document.getElementById('kembalikanForm').action = btn.dataset.kembalikanAction;
            document.getElementById('kembalikanItemName').textContent = btn.dataset.kembalikanName;
            bootstrap.Modal.getOrCreateInstance(document.getElementById('kembalikanModal')).show();
        });
    });
</script>
@endpush
