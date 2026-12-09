@extends('layouts.app')

@section('title', 'Peminjaman Ruang - Museum')
@section('breadcrumb', 'Peminjaman Ruang')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
    .action-btn { padding:.35rem .75rem; font-size:.85rem; margin:0 .25rem; }
    .pagination { margin:0; flex-wrap:wrap; gap:.5rem; }
    .pagination .page-link { border:1px solid #dee2e6; border-radius:6px; padding:.5rem .75rem; font-size:.9rem; color:#0d6efd; transition:all .2s ease; }
    .pagination .page-link:hover { color:#fff; background-color:#0d6efd; border-color:#0d6efd; transform:translateY(-2px); }
    .pagination .page-item.active .page-link { background-color:#0d6efd; border-color:#0d6efd; color:#fff; }
    .pagination-wrapper { display:flex; justify-content:center; align-items:center; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-building page-title-icon"></i>Peminjaman Ruang</h2>
            <p class="text-muted mb-0">Kelola data peminjaman ruang museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import me-2"></i>Import Excel
                </button>
                <a href="{{ route('peminjaman-ruang.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Data Peminjaman
                </a>
            @endauth
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row mb-4 g-3">
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#1d4ed8,#1e3a8a)">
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
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#059669,#065f46)">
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
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#d97706,#92400e)">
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
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#7c3aed,#5b21b6)">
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
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            @php
                $hariIni = \Carbon\Carbon::today();
                $aktifMulai = request('start_date');
                $aktifSampai = request('end_date');
                $modeSemua = !request('start_date') && !request('end_date');
                $queryTambahan = array_filter(['per_page' => request('per_page'), 'sort' => request('sort'), 'tab' => $tab !== 'semua' ? $tab : null], fn($v) => $v !== null && $v !== '');
                $presetPeriode = [
                    'Hari Ini' => [$hariIni->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    'Kemarin' => [$hariIni->copy()->subDay()->format('Y-m-d'), $hariIni->copy()->subDay()->format('Y-m-d')],
                    '7 Hari Terakhir' => [$hariIni->copy()->subDays(6)->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    '30 Hari Terakhir' => [$hariIni->copy()->subDays(29)->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    'Bulan Ini' => [$hariIni->copy()->startOfMonth()->format('Y-m-d'), $hariIni->copy()->endOfMonth()->format('Y-m-d')],
                    'Bulan Lalu' => [$hariIni->copy()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'), $hariIni->copy()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d')],
                    'Tahun Ini' => [$hariIni->copy()->startOfYear()->format('Y-m-d'), $hariIni->copy()->endOfYear()->format('Y-m-d')],
                ];
            @endphp

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fw-bold me-1"><i class="fas fa-filter me-1"></i>Periode:</span>
                <a href="{{ route('peminjaman-ruang.index') }}{{ $queryTambahan ? '?' . http_build_query($queryTambahan) : '' }}" class="btn btn-sm rounded-pill {{ $modeSemua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                @foreach ($presetPeriode as $labelPreset => $rentangPreset)
                    <a href="{{ route('peminjaman-ruang.index') }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $queryTambahan)) }}"
                        class="btn btn-sm rounded-pill {{ !$modeSemua && $aktifMulai === $rentangPreset[0] && $aktifSampai === $rentangPreset[1] ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $labelPreset }}</a>
                @endforeach
                @if ($modeSemua)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Semua Data</span>
                @elseif ($aktifMulai && $aktifSampai)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: {{ \Carbon\Carbon::parse($aktifMulai)->locale('id')->translatedFormat('j F Y') }} - {{ \Carbon\Carbon::parse($aktifSampai)->locale('id')->translatedFormat('j F Y') }}</span>
                @elseif ($aktifMulai)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Dari {{ \Carbon\Carbon::parse($aktifMulai)->locale('id')->translatedFormat('j F Y') }}</span>
                @elseif ($aktifSampai)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto"><i class="fas fa-calendar-alt me-1"></i>Periode: Sampai {{ \Carbon\Carbon::parse($aktifSampai)->locale('id')->translatedFormat('j F Y') }}</span>
                @endif
            </div>

            <hr class="my-3" style="opacity: 0.1;">

            <div class="d-flex flex-wrap align-items-end gap-3">
                <form action="{{ route('peminjaman-ruang.index') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                        <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                    </div>
                    <div>
                        <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                        <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                    </div>
                    @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
                    @if(request('sort')) <input type="hidden" name="sort" value="{{ request('sort') }}"> @endif
                    @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Terapkan</button>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                    <div class="input-group" style="flex: 1 1 220px; max-width: 320px;">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari nama peminjam / dasar / keterangan..." onkeyup="searchTable()">
                    </div>
                    <select class="form-select" style="width: auto;" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page')==25?'selected':'' }}>25 per halaman</option>
                        <option value="50" {{ request('per_page')==50?'selected':'' }}>50 per halaman</option>
                        <option value="100" {{ request('per_page')==100?'selected':'' }}>100 per halaman</option>
                    </select>
                    <a href="{{ route('peminjaman-ruang.export', array_merge(request()->only(['start_date','end_date']), ['tab' => $tab])) }}" class="btn btn-success">
                        <i class="fas fa-file-excel me-1"></i>Export Excel
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Tab Status Peminjaman -->
    @php
        $paramTab = request()->except(['tab', 'status', 'page']);
        $daftarTab = [
            'aktif'   => ['label' => 'Sedang Dipinjam', 'ikon' => 'fas fa-clock'],
            'riwayat' => ['label' => 'Riwayat', 'ikon' => 'fas fa-history'],
            'semua'   => ['label' => 'Semua', 'ikon' => 'fas fa-list'],
        ];
    @endphp
    <ul class="nav nav-tabs tab-peminjaman mb-3">
        @foreach ($daftarTab as $kunciTab => $infoTab)
            <li class="nav-item">
                <a class="nav-link {{ $tab === $kunciTab ? 'active' : '' }}" href="{{ route('peminjaman-ruang.index') }}?{{ http_build_query(array_merge($paramTab, ['tab' => $kunciTab])) }}">
                    <i class="{{ $infoTab['ikon'] }} me-1"></i>{{ $infoTab['label'] }}
                    @if ($kunciTab === 'aktif' && $jumlahTerlambat > 0)
                        <span class="badge bg-danger ms-1">{{ $jumlahTerlambat }} terlambat</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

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
                                <th class="pe-4 text-center" style="width:16%">Aksi</th>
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
                                            <span class="badge bg-info text-dark">{{ $item->ruang->nama_ruang }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($item->dasar_peminjaman, 50) ?? '-' }}</td>
                                    <td>
                                        <span class="badge bg-{{ $item->status=='dikembalikan'?'success':'warning text-dark' }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                        @if($item->tanggal_kembali_aktual)
                                            <div><small class="text-muted">Kembali: {{ $item->tanggal_kembali_aktual->format('d M Y') }}</small></div>
                                        @endif
                                        @if($item->hariTerlambat() > 0)
                                            <div><span class="badge bg-danger">Terlambat {{ $item->hariTerlambat() }} hari</span></div>
                                        @endif
                                    </td>
                                    <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-center gap-1">
                                            @auth
                                                <a href="{{ route('peminjaman-ruang.edit', $item) }}"
                                                    class="btn btn-sm btn-warning action-btn" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger action-btn"
                                                    onclick="openDeleteModal('{{ route('peminjaman-ruang.destroy', $item) }}', '{{ $item->peminjam?->nama ?? $item->nama_peminjam }}')"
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
                                <i class="fas fa-download me-1"></i>Download Template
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
                        <p>Hapus data peminjaman dari <strong id="deleteItemName"></strong>?</p>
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
    function openDeleteModal(url, name) {
        document.getElementById('deleteForm').action = url;
        document.getElementById('deleteItemName').textContent = name;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
