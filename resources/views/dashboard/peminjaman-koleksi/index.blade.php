@extends('layouts.app')

@section('title', 'Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Peminjaman Koleksi')

@section('content')
    <x-page-header icon="fa-box-open" title="Peminjaman Koleksi">
        Kelola data peminjaman koleksi museum
        <x-slot:actions>
            @auth
                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import me-2"></i>Import Excel
                </button>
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
    <x-filter-periode route="peminjaman-koleksi" :tab="$tab" :query="$queryTambahan" :export-only="['start_date', 'end_date', 'search']" search-placeholder="Cari peminjam, koleksi, no regis...">
        <x-slot:form-extra>
            @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
            @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
        </x-slot:form-extra>
    </x-filter-periode>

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
                <a class="nav-link {{ $tab === $kunciTab ? 'active' : '' }}" href="{{ route('peminjaman-koleksi.index') }}?{{ http_build_query(array_merge($paramTab, ['tab' => $kunciTab])) }}">
                    <i class="{{ $infoTab['ikon'] }} me-1"></i>{{ $infoTab['label'] }}
                    @if ($kunciTab === 'aktif' && $jumlahTerlambat > 0)
                        <span class="badge bg-danger ms-1">{{ $jumlahTerlambat }} terlambat</span>
                    @endif
                </a>
            </li>
        @endforeach
    </ul>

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
                                <th style="width:12%">Nomor Regis</th>
                                <th style="width:13%">Tgl Peminjaman</th>
                                <th style="width:13%">Tgl Kembali</th>
                                <th class="text-center pe-4" style="width:10%">Aksi</th>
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
                                            <span class="badge bg-success">
                                                {{ $peminjaman->tanggal_kembali->format('d M Y') }}
                                            </span>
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
                                    <td class="text-center pe-4" onclick="event.stopPropagation()">
                                        <div class="d-flex justify-content-center gap-2">
                                            @auth
                                                <a href="{{ route('peminjaman-koleksi.edit', $peminjaman) }}"
                                                    class="btn btn-sm btn-warning" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                <button type="button" class="btn btn-sm btn-danger"
                                                    onclick="openDeleteModal('{{ route('peminjaman-koleksi.destroy', $peminjaman) }}')"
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
                            Pastikan file Excel memiliki kolom: <strong>Peminjam, Nama Koleksi, Nomor Regis, Tanggal Peminjaman</strong>.
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Pilih File Excel</label>
                            <input type="file" class="form-control" name="file" required accept=".xlsx,.xls,.csv">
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
                        @csrf @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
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
    function openDeleteModal(action) {
        document.getElementById('deleteForm').action = action;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush
