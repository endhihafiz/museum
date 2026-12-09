@extends('layouts.app')

@section('title', 'Riwayat Kunjungan - Museum')
@section('breadcrumb', 'Riwayat Kunjungan')

@push('styles')
    <style>
        .summary-card {
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.25s ease;
        }

        .summary-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 10px 24px rgba(0, 0, 0, 0.12) !important;
        }

        .summary-card::before {
            content: "";
            position: absolute;
            top: -45%;
            right: -15%;
            width: 180px;
            height: 180px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 50%;
        }

        .summary-value {
            font-size: 1.75rem;
            font-weight: 700;
            margin: 0.35rem 0;
        }

        .table-hover tbody tr:hover {
            background-color: #f8f9fa;
        }

        /* Pagination Styling */
        .pagination {
            margin: 0;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .pagination .page-link {
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-size: 0.9rem;
            color: #0d6efd;
            transition: all 0.2s ease;
        }

        .pagination .page-link:hover {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            transform: translateY(-2px);
        }

        .pagination .page-item.active .page-link {
            background-color: #0d6efd;
            border-color: #0d6efd;
            color: #fff;
            box-shadow: 0 2px 8px rgba(13, 110, 253, 0.3);
        }

        .pagination .page-item.disabled .page-link {
            color: #6c757d;
            border-color: #dee2e6;
            cursor: not-allowed;
        }

        .pagination-wrapper {
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 0;
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-7">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-history page-title-icon"></i>Riwayat Kunjungan</h2>
            <p class="text-muted mb-0">Data histori kunjungan museum</p>
        </div>
        <div class="col-md-5">
            @auth
                <div class="d-flex flex-wrap gap-2 justify-content-end">
                    <button class="btn btn-success" onclick="openModal()">
                        <i class="fas fa-plus me-1"></i>Tambah Kunjungan
                    </button>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#importModal">
                        <i class="fas fa-file-import me-1"></i>Import Excel
                    </button>
                    <a href="{{ route('kunjungan.rekap-bulanan') }}" class="btn btn-outline-primary" target="_blank">
                        <i class="fas fa-print me-1"></i>Cetak Rekap Bulanan
                    </a>
                </div>
            @endauth
        </div>
    </div>

    <!-- Summary Cards -->
    @if (($semuaPeriode ?? false) || (isset($startDate) && isset($endDate)))
        <div class="row g-4 mb-4">
            <div class="col-md-4 col-sm-6">
                <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #3b82f6, #1d4ed8);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Hari</div>
                            <div class="summary-value">{{ number_format($totalHari) }}</div>
                            <div class="small opacity-75">Dalam periode ini</div>
                        </div>
                        <i class="fas fa-calendar-alt fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #10b981, #059669);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Kunjungan</div>
                            <div class="summary-value">{{ number_format($totalKunjungan) }}</div>
                            <div class="small opacity-75">Semua kategori</div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4 col-sm-6">
                <div class="summary-card shadow-sm" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Rata-rata/Hari</div>
                            <div class="summary-value">{{ number_format($averagePerDay) }}</div>
                            <div class="small opacity-75">Kunjungan per hari</div>
                        </div>
                        <i class="fas fa-chart-line fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Toolbar & Filter Periode (satu panel) -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            @php
                $hariIni = \Carbon\Carbon::today();
                $aktifMulai = $startDate ?? null;
                $aktifSampai = $endDate ?? null;
                $modeSemua = $semuaPeriode ?? false;
                $queryTambahan = request('per_page') ? ['per_page' => request('per_page')] : [];
                $presetPeriode = [
                    'Hari Ini' => [$hariIni->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    'Kemarin' => [
                        $hariIni->copy()->subDay()->format('Y-m-d'),
                        $hariIni->copy()->subDay()->format('Y-m-d'),
                    ],
                    '7 Hari Terakhir' => [$hariIni->copy()->subDays(6)->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    '30 Hari Terakhir' => [$hariIni->copy()->subDays(29)->format('Y-m-d'), $hariIni->format('Y-m-d')],
                    'Bulan Ini' => [
                        $hariIni->copy()->startOfMonth()->format('Y-m-d'),
                        $hariIni->copy()->endOfMonth()->format('Y-m-d'),
                    ],
                    'Bulan Lalu' => [
                        $hariIni->copy()->subMonthNoOverflow()->startOfMonth()->format('Y-m-d'),
                        $hariIni->copy()->subMonthNoOverflow()->endOfMonth()->format('Y-m-d'),
                    ],
                    'Tahun Ini' => [
                        $hariIni->copy()->startOfYear()->format('Y-m-d'),
                        $hariIni->copy()->endOfYear()->format('Y-m-d'),
                    ],
                ];
            @endphp

            <div class="d-flex flex-wrap align-items-center gap-2">
                <span class="fw-bold me-1">
                    <i class="fas fa-filter me-1"></i>Periode:
                </span>
                <a href="{{ url('/kunjungan/riwayat') }}?{{ http_build_query(array_merge(['periode' => 'semua'], $queryTambahan)) }}"
                    class="btn btn-sm rounded-pill {{ $modeSemua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                @foreach ($presetPeriode as $labelPreset => $rentangPreset)
                    <a href="{{ url('/kunjungan/riwayat') }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $queryTambahan)) }}"
                        class="btn btn-sm rounded-pill {{ !$modeSemua && $aktifMulai === $rentangPreset[0] && $aktifSampai === $rentangPreset[1] ? 'btn-primary' : 'btn-outline-secondary' }}">{{ $labelPreset }}</a>
                @endforeach
                @if ($modeSemua)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Periode: Semua Data
                    </span>
                @elseif ($aktifMulai && $aktifSampai)
                    <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 ms-auto">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Periode: {{ \Carbon\Carbon::parse($aktifMulai)->locale('id')->translatedFormat('j F Y') }}
                        - {{ \Carbon\Carbon::parse($aktifSampai)->locale('id')->translatedFormat('j F Y') }}
                    </span>
                @endif
            </div>

            <hr class="my-3" style="opacity: 0.1;">

            <div class="d-flex flex-wrap align-items-end gap-3">
                <form action="{{ url('/kunjungan/riwayat') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                        <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                    </div>
                    <div>
                        <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                        <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                    </div>
                    @if (request('per_page'))
                        <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                    @endif
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-check me-1"></i>Terapkan
                    </button>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                    <div class="input-group" style="flex: 1 1 220px; max-width: 320px;">
                        <span class="input-group-text bg-white">
                            <i class="fas fa-search text-muted"></i>
                        </span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari berdasarkan tanggal..." onkeyup="searchTable()">
                    </div>
                    <select class="form-select" style="width: auto;" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per halaman</option>
                        <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per halaman</option>
                        <option value="31" {{ request('per_page') == 31 ? 'selected' : '' }}>31 per halaman</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per halaman</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per halaman</option>
                    </select>
                    <button class="btn btn-success" onclick="exportExcel()">
                        <i class="fas fa-file-export me-1"></i>Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                <h5 class="mb-0 fw-bold">
                    Data Riwayat
                </h5>
            </div>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center fw-bold" style="width: 14%">Tanggal</th>
                            <th class="text-center fw-bold" style="width: 15%">PA, RA, KB /Paud</th>
                            <th class="text-center fw-bold" style="width: 8%">SD</th>
                            <th class="text-center fw-bold" style="width: 8%">SMP</th>
                            <th class="text-center fw-bold" style="width: 8%">SMA</th>
                            <th class="text-center fw-bold" style="width: 8%">WNA</th>
                            <th class="text-center fw-bold" style="width: 8%">Umum</th>
                            <th class="text-center fw-bold" style="width: 9%">Penelitian</th>
                            <th class="text-center fw-bold" style="width: 8%">Gratis</th>
                            <th class="text-center fw-bold" style="width: 6%">Total</th>
                                <th class="text-center fw-bold" style="width: 8%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($data as $item)
                            <tr id="row-{{ $item->id }}" data-tanggal="{{ $item->tanggal }}">
                                <td class="fw-bold text-center">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->locale('id')->translatedFormat('j F Y') }}
                                </td>
                                <td class="text-center" id="data-paud">
                                    <x-kunjungan-table-cell :value="$item->paud" category="paud" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-sd">
                                    <x-kunjungan-table-cell :value="$item->sd" category="sd" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-smp">
                                    <x-kunjungan-table-cell :value="$item->smp" category="smp" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-sma">
                                    <x-kunjungan-table-cell :value="$item->sma" category="sma" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-wna">
                                    <x-kunjungan-table-cell :value="$item->wna" category="wna" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-umum">
                                    <x-kunjungan-table-cell :value="$item->umum" category="umum" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-penelitian">
                                    <x-kunjungan-table-cell :value="$item->penelitian" category="penelitian" :tanggal="$item->tanggal" />
                                </td>
                                <td class="text-center" id="data-gratis">
                                    <x-kunjungan-table-cell :value="$item->gratis" category="gratis" :tanggal="$item->tanggal"
                                        type="gratis" />
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2"
                                        id="data-total">{{ $item->total }}</span>
                                </td>
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning" type="button"
                                            data-bs-toggle="tooltip" data-bs-placement="left"
                                            title="Untuk mengedit, klik angka pada tabel">
                                            <i class="fas fa-info-circle me-1"></i>Cara Edit
                                        </button>
                                    </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11"
                                    class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-calendar-times fa-3x mb-3 opacity-50"></i>
                                        <h5>Belum Ada Data</h5>
                                        @if (request('start_date') || request('end_date'))
                                            <p>Tidak ada data kunjungan pada rentang tanggal yang dipilih</p>
                                            <button class="btn btn-sm btn-primary" onclick="resetFilter()">
                                                <i class="fas fa-times me-1"></i>Hapus Filter
                                            </button>
                                        @else
                                            <p>Belum ada riwayat kunjungan</p>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if (method_exists($data, 'hasPages') && $data->hasPages())
            <div class="card-footer bg-white border-0">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 py-3">
                    <div class="text-muted small">
                        Menampilkan <strong>{{ $data->firstItem() }}</strong> sampai
                        <strong>{{ $data->lastItem() }}</strong>
                        dari <strong>{{ $data->total() }}</strong> hasil
                    </div>
                    <nav class="pagination-wrapper">
                        {{ $data->links('pagination::bootstrap-5') }}
                    </nav>
                </div>
            </div>
        @endif
    </div>

    <!-- Import Modal -->
    @auth
            <div class="modal fade" id="importModal" tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header border-0 bg-primary bg-opacity-10">
                            <h5 class="modal-title fw-bold">
                                <i class="fas fa-file-import text-primary me-2"></i>Import Data Excel
                            </h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <form action="{{ url('/kunjungan/import') }}" method="POST" enctype="multipart/form-data" onsubmit="
                            const btn = this.querySelector('.btn-primary');
                            btn.innerHTML = '<i class=\'fas fa-spinner fa-spin me-1\'></i>Mengimport...';
                            setTimeout(() => {
                                btn.disabled = true;
                                const modal = bootstrap.Modal.getInstance(document.getElementById('importModal'));
                                if (modal) modal.hide();
                            }, 10);
                        ">
                            @csrf
                            <div class="modal-body">
                                <div class="alert alert-info d-flex align-items-start" role="alert">
                                    <i class="fas fa-info-circle me-2 mt-1"></i>
                                    <div>
                                        <strong>Format File:</strong>
                                        <ul class="mb-0 mt-2">
                                            <li>File harus berformat .xlsx, .xls, atau .csv</li>
                                            <li>Kolom yang diperlukan: <code class="small">Tanggal, PA, RA, KB /Paud, SD, SMP, SMA, WNA, Umum, Penelitian, Gratis</code></li>
                                            <li>Tanggal harus dalam format YYYY-MM-DD</li>
                                        </ul>
                                    </div>
                                </div>

                                <div class="mb-3">
                                    <label class="form-label fw-bold">Pilih File Excel</label>
                                    <input type="file" class="form-control" name="file" accept=".xlsx,.xls,.csv"
                                        required>
                                </div>

                                <div class="text-center">
                                    <a href="{{ url('/kunjungan/template') }}" class="btn btn-sm btn-outline-primary">
                                        <i class="fas fa-download me-1"></i>Download Template
                                    </a>
                                </div>
                            </div>
                            <div class="modal-footer border-0">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-upload me-1"></i>Upload & Import
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
    @endauth

    <!-- Delete Confirmation Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0 bg-danger bg-opacity-10">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-2">Apakah Anda yakin ingin menghapus data kunjungan pada tanggal:</p>
                    <p class="fw-bold text-danger fs-5" id="deleteTanggal"></p>
                    <p class="text-muted small mb-0">Tindakan ini tidak dapat dibatalkan.</p>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                        <i class="fas fa-trash me-1"></i>Hapus
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('components.kunjungan-modal')
    @include('components.detail-category-modal')

@endsection

@push('scripts')
    <script src="{{ asset('js/riwayat-kunjungan.js') }}"></script>
    <script>
        // Filter Functions
        function resetFilter() {
            window.location.href = '{{ url('/kunjungan/riwayat') }}';
        }

        // Pagination Function
        function changePerPage(perPage) {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', perPage);
            url.searchParams.set('page', 1);
            window.location.href = url.toString();
        }

        // Toast Notification
        function showToast(message, type) {
            const toastContainer = document.createElement('div');
            toastContainer.className = 'position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';

            const toast = document.createElement('div');
            toast.className = `toast align-items-center text-white bg-${type} border-0`;
            toast.setAttribute('role', 'alert');
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-${type === 'success' ? 'check-circle' : type === 'danger' ? 'exclamation-circle' : 'info-circle'} me-2"></i>
                        ${message}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;

            toastContainer.appendChild(toast);
            document.body.appendChild(toastContainer);

            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();

            toast.addEventListener('hidden.bs.toast', function() {
                toastContainer.remove();
            });
        }
    </script>
@endpush
