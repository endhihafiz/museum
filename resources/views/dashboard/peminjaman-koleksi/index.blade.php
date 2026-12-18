@extends('layouts.app')

@section('title', 'Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Peminjaman Koleksi')

@section('content')
    <x-page-header icon="fa-box-open" title="Peminjaman Koleksi">
        Kelola data peminjaman koleksi museum
        <x-slot:actions>
            @auth
                <x-excel-menu class="me-2" import-target="#importModal"
                    :export-url="route('peminjaman-koleksi.export', array_merge(request()->only(['start_date', 'end_date', 'search']), ['tab' => $tab]))"
                    :template-url="route('peminjaman-koleksi.template')" />
                <a href="{{ route('peminjaman-koleksi.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Peminjaman Baru
                </a>
            @endauth
        </x-slot:actions>
    </x-page-header>

    <!-- Toolbar & Filter Periode (satu panel) -->
    @php
        $queryTambahan = array_filter(['search' => request('search'), 'tab' => $tab !== 'semua' ? $tab : null], fn($v) => $v !== null && $v !== '');
    @endphp
    <x-filter-periode route="peminjaman-koleksi" :tab="$tab" :query="$queryTambahan" search-placeholder="Cari peminjam, koleksi, no regis...">
        <x-slot:form-extra>
            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
            @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
        </x-slot:form-extra>
    </x-filter-periode>

    <!-- Tab Status Peminjaman -->
    <x-peminjaman-tabs route="peminjaman-koleksi.index" :tab="$tab" :jumlah-terlambat="$jumlahTerlambat" />

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($peminjamans->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:22%">Peminjam</th>
                                <th style="width:25%">Nama Koleksi</th>
                                <th style="width:12%">No. Registrasi</th>
                                <th style="width:13%">Tgl Peminjaman</th>
                                <th style="width:13%">Tgl Kembali</th>
                                <th class="text-center pe-4" style="width:18%;min-width:300px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjamans as $peminjaman)
                                <tr onclick="window.location='{{ route('peminjaman-koleksi.show', $peminjaman) }}'" style="cursor:pointer">
                                    <td class="ps-4">
                                        {{ ($peminjamans->currentPage()-1)*$peminjamans->perPage()+$loop->iteration }}
                                    </td>
                                    <td>
                                        <div class="fw-bold">{{ $peminjaman->peminjam?->nama ?? '-' }}</div>
                                        <small class="text-muted">{{ $peminjaman->peminjam?->no_hp ?? '' }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $peminjaman->koleksiMuseum?->nama_koleksi ?? '-' }}</div>
                                        <small class="text-muted">{{ $peminjaman->koleksiMuseum?->kategori?->nama ?? '' }}</small>
                                    </td>
                                    <td>{{ $peminjaman->nomor_regis ?? '-' }}</td>
                                    <td>{{ $peminjaman->tanggal_peminjaman?->format('d M Y') }}</td>
                                    <td>
                                        @if($peminjaman->tanggal_kembali)
                                            <span class="badge badge-tema-netral">
                                                {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                        @if($peminjaman->tanggal_kembali_aktual)
                                            <div><small class="text-muted">Aktual: {{ $peminjaman->tanggal_kembali_aktual->format('d M Y') }}</small></div>
                                        @endif
                                        <x-badge-terlambat :hari="$peminjaman->hariTerlambat()" />
                                    </td>
                                    <td class="text-center pe-4" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-center gap-2 flex-wrap">
                                            @auth
                                                @if($peminjaman->status !== 'dikembalikan')
                                                    <button type="button" class="btn btn-aksi btn-aksi-kembalikan"
                                                        data-kembalikan-trigger data-kembalikan-action="{{ route('peminjaman-koleksi.kembalikan', $peminjaman) }}" data-kembalikan-name="peminjaman koleksi {{ $peminjaman->koleksiMuseum?->nama_koleksi }} atas nama {{ $peminjaman->peminjam?->nama }}"
                                                        title="Kembalikan">
                                                        <i class="fas fa-rotate-left"></i> Kembalikan
                                                    </button>
                                                @endif
                                                <a href="{{ route('peminjaman-koleksi.edit', $peminjaman) }}"
                                                    class="btn btn-aksi btn-aksi-edit" title="Edit">
                                                    <i class="fas fa-edit"></i> Edit
                                                </a>
                                                <button type="button" class="btn btn-aksi btn-aksi-hapus"
                                                    data-delete-trigger data-delete-action="{{ route('peminjaman-koleksi.destroy', $peminjaman) }}" data-delete-name="data peminjaman koleksi atas nama {{ $peminjaman->peminjam?->nama }}"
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
                        <div class="d-flex justify-content-center">
                            {{ $peminjamans->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-box-open', 'pesan' => $tab === 'aktif' ? 'Tidak ada peminjaman koleksi yang sedang berjalan' : ($tab === 'riwayat' ? 'Belum ada riwayat pengembalian peminjaman koleksi' : 'Belum ada data peminjaman koleksi')])
                    @slot('aksi')
                        @auth
                            <a href="{{ route('peminjaman-koleksi.create') }}" class="btn btn-primary btn-sm">
                                <i class="fas fa-plus me-1"></i>Tambah Peminjaman Pertama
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
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold">Import Data Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form action="{{ route('peminjaman-koleksi.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-info small">
                            <i class="fas fa-info-circle me-1"></i>
                            Pastikan file Excel memiliki kolom: <strong>Peminjam, Nama Koleksi, No. Registrasi, Tanggal Peminjaman</strong>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih File Excel</label>
                            <input type="file" class="form-control" name="file" required accept=".xlsx,.xls,.csv">
                        </div>
                        <div class="text-center">
                            <a href="{{ route('peminjaman-koleksi.template') }}" class="btn btn-sm btn-outline-primary">
                                <i class="fas fa-download me-1"></i>Unduh Template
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
