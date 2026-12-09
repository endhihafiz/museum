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
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-book-open page-title-icon"></i>Peminjaman Buku</h2>
            <p class="text-muted mb-0">Kelola data peminjaman buku perpustakaan museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                <a href="{{ route('peminjaman-buku.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Peminjaman
                </a>
            @endauth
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

    <!-- Toolbar & Filter Periode (satu panel) -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            @php
                $hariIni = \Carbon\Carbon::today();
                $aktifMulai = request('start_date');
                $aktifSampai = request('end_date');
                $modeSemua = !request('start_date') && !request('end_date');
                $queryTambahan = array_filter(['tab' => $tab !== 'semua' ? $tab : null, 'per_page' => request('per_page')], fn($v) => $v !== null && $v !== '');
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
                <a href="{{ route('peminjaman-buku.index') }}{{ $queryTambahan ? '?' . http_build_query($queryTambahan) : '' }}" class="btn btn-sm rounded-pill {{ $modeSemua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                @foreach ($presetPeriode as $labelPreset => $rentangPreset)
                    <a href="{{ route('peminjaman-buku.index') }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $queryTambahan)) }}"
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
                <form method="GET" action="{{ route('peminjaman-buku.index') }}" class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                        <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                    </div>
                    <div>
                        <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                        <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                    </div>
                    @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
                    @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Terapkan</button>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                    <div class="input-group" style="flex: 1 1 220px; max-width: 300px;">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari peminjam, judul buku..." onkeyup="searchTable()">
                    </div>
                    <select class="form-select" style="width: auto;" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10/halaman</option>
                        <option value="25" {{ request('per_page')==25?'selected':'' }}>25/halaman</option>
                        <option value="50" {{ request('per_page')==50?'selected':'' }}>50/halaman</option>
                    </select>
                    <a href="{{ route('peminjaman-buku.export', array_merge(request()->only(['start_date', 'end_date', 'search']), ['tab' => $tab])) }}" class="btn btn-success">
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
                <a class="nav-link {{ $tab === $kunciTab ? 'active' : '' }}" href="{{ route('peminjaman-buku.index') }}?{{ http_build_query(array_merge($paramTab, ['tab' => $kunciTab])) }}">
                    <i class="{{ $infoTab['ikon'] }} me-1"></i>{{ $infoTab['label'] }}
                    @if ($kunciTab === 'aktif' && $jumlahTerlambat > 0)
                        <span class="badge bg-danger ms-1">{{ $jumlahTerlambat }} terlambat</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($peminjamans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:22%">Peminjam</th>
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
                                    <div class="fw-bold">{{ $peminjaman->peminjam?->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $peminjaman->peminjam?->no_hp ?? '' }}</small>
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
                                    @if($peminjaman->tanggal_kembali_aktual)
                                        <div><small class="text-muted">Aktual: {{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</small></div>
                                    @endif
                                    @if($peminjaman->hariTerlambat() > 0)
                                        <div><span class="badge bg-danger">Terlambat {{ $peminjaman->hariTerlambat() }} hari</span></div>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-{{ $peminjaman->status=='dikembalikan'?'success':'warning text-dark' }}">
                                        {{ $peminjaman->status=='dikembalikan' ? 'Dikembalikan' : 'Dipinjam' }}
                                    </span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1">
                                        @auth
                                            <a href="{{ route('peminjaman-buku.edit', $peminjaman) }}"
                                                class="btn btn-sm btn-warning" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-sm btn-danger"
                                                onclick="openDeleteModal('{{ route('peminjaman-buku.destroy', $peminjaman) }}', '{{ $peminjaman->peminjam?->nama }}')"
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
                @component('partials.empty-state', ['ikon' => 'fas fa-book-open', 'pesan' => $tab === 'aktif' ? 'Tidak ada peminjaman buku yang sedang berjalan' : ($tab === 'riwayat' ? 'Belum ada riwayat pengembalian peminjaman buku' : 'Belum ada data peminjaman buku')])
                    @slot('aksi')
                        @auth
                            <a href="{{ route('peminjaman-buku.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Peminjaman Pertama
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
