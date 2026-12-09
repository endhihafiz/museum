@extends('layouts.app')

@section('title', 'Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Peminjaman Koleksi')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-box-open page-title-icon"></i>Peminjaman Koleksi</h2>
            <p class="text-muted mb-0">Kelola data peminjaman koleksi museum</p>
        </div>
        <div class="col-md-6 text-end">
            @auth
                <button type="button" class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#importModal">
                    <i class="fas fa-file-import me-2"></i>Import Excel
                </button>
                <a href="{{ route('peminjaman-koleksi.create') }}" class="btn btn-success">
                    <i class="fas fa-plus me-2"></i>Tambah Peminjaman Baru
                </a>
            @endauth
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
                $queryTambahan = array_filter(['search' => request('search'), 'tab' => $tab !== 'semua' ? $tab : null], fn($v) => $v !== null && $v !== '');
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
                <a href="{{ route('peminjaman-koleksi.index') }}{{ $queryTambahan ? '?' . http_build_query($queryTambahan) : '' }}" class="btn btn-sm rounded-pill {{ $modeSemua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                @foreach ($presetPeriode as $labelPreset => $rentangPreset)
                    <a href="{{ route('peminjaman-koleksi.index') }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $queryTambahan)) }}"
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
                <form action="{{ route('peminjaman-koleksi.index') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                        <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                    </div>
                    <div>
                        <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                        <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                    </div>
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if($tab !== 'semua') <input type="hidden" name="tab" value="{{ $tab }}"> @endif
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Terapkan</button>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                    <div class="input-group" style="flex: 1 1 220px; max-width: 320px;">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari peminjam, koleksi, no regis..." onkeyup="searchTable()">
                    </div>
                    <a href="{{ route('peminjaman-koleksi.export', array_merge(request()->only(['start_date', 'end_date', 'search']), ['tab' => $tab])) }}" class="btn btn-success">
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
