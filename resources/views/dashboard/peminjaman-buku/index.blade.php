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
    <x-page-header icon="fa-book-open" title="Peminjaman Buku">
        Kelola data peminjaman buku perpustakaan museum
        <x-slot:actions>
            @auth
                <x-excel-menu class="me-2"
                    :export-url="route('peminjaman-buku.export', array_merge(request()->only(['start_date', 'end_date', 'search']), ['tab' => $tab]))" />
                <a href="{{ route('peminjaman-buku.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Peminjaman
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
                        <div class="text-white-50">Total</div>
                        <div class="summary-value">{{ $totalPeminjaman }}</div>
                    </div>
                    <i class="fas fa-book fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#92400e,#b45309)">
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
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#256b41,#2e7d4f)">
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
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#6f5b45,#8a755a)">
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
    @php
        $queryTambahan = array_filter(['tab' => $tab !== 'semua' ? $tab : null, 'per_page' => request('per_page')], fn($v) => $v !== null && $v !== '');
    @endphp
    <x-filter-periode route="peminjaman-buku" :tab="$tab" :query="$queryTambahan" search-placeholder="Cari peminjam, judul buku..." search-max="300px">
        <x-slot:form-extra>
            @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
            @if(request('per_page')) <input type="hidden" name="per_page" value="{{ request('per_page') }}"> @endif
        </x-slot:form-extra>
        <x-slot:toolbar-extra>
            <select class="form-select" style="width: auto;" id="perPageSelect" onchange="changePerPage(this.value)">
                <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10/halaman</option>
                <option value="25" {{ request('per_page')==25?'selected':'' }}>25/halaman</option>
                <option value="50" {{ request('per_page')==50?'selected':'' }}>50/halaman</option>
            </select>
        </x-slot:toolbar-extra>
    </x-filter-periode>

    <!-- Tab Status Peminjaman -->
    <x-peminjaman-tabs route="peminjaman-buku.index" :tab="$tab" :jumlah-terlambat="$jumlahTerlambat" />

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
                                <th class="pe-4 text-center" style="width:20%;min-width:300px">Aksi</th>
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
                                    <x-badge-terlambat :hari="$peminjaman->hariTerlambat()" />
                                </td>
                                <td>
                                    <span class="badge {{ $peminjaman->status=='dikembalikan' ? 'badge-tema-positif' : 'badge-tema-peringatan' }}">
                                        {{ $peminjaman->status=='dikembalikan' ? 'Dikembalikan' : 'Dipinjam' }}
                                    </span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1 flex-wrap">
                                        @auth
                                            @if($peminjaman->status !== 'dikembalikan')
                                                    <button type="button" class="btn btn-aksi btn-aksi-kembalikan"
                                                        data-kembalikan-trigger data-kembalikan-action="{{ route('peminjaman-buku.kembalikan', $peminjaman) }}" data-kembalikan-name="peminjaman buku {{ $peminjaman->koleksiBuku?->judul }} atas nama {{ $peminjaman->peminjam?->nama }}"
                                                        title="Kembalikan">
                                                        <i class="fas fa-rotate-left"></i> Kembalikan
                                                    </button>
                                            @endif
                                            <a href="{{ route('peminjaman-buku.edit', $peminjaman) }}"
                                                class="btn btn-aksi btn-aksi-edit" title="Edit">
                                                <i class="fas fa-edit"></i> Edit
                                            </a>
                                            <button type="button" class="btn btn-aksi btn-aksi-hapus"
                                                data-delete-trigger data-delete-action="{{ route('peminjaman-buku.destroy', $peminjaman) }}" data-delete-name="data peminjaman buku atas nama {{ $peminjaman->peminjam?->nama }}"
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
