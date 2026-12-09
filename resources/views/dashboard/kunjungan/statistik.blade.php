@extends('layouts.app')

@section('title', 'Statistik Institusi - Museum')
@section('breadcrumb', 'Statistik Institusi')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/custom.css') }}">
    <style>
        .summary-card {
            border-radius: 12px;
            padding: 1.5rem;
            color: white;
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .summary-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15) !important;
        }

        .summary-card::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -20%;
            width: 200px;
            height: 200px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .summary-value {
            font-size: 2rem;
            font-weight: bold;
            margin: 0.5rem 0;
        }

        .kategori-table {
            border-radius: 12px;
            overflow: hidden;
        }

        .kategori-header {
            background: linear-gradient(135deg, #1e3a8a, #1e40af);
            color: white;
            padding: 1rem;
            font-weight: 600;
            border-radius: 12px 12px 0 0;
        }
    </style>
@endpush

@section('content')
    <!-- Header -->
    <div class="row mb-4 align-items-center">
        <div class="col-md-8">
            <h2 class="fw-bold mb-2 page-title"><i class="fas fa-chart-bar page-title-icon"></i>Statistik Institusi</h2>
            <p class="text-muted mb-0">Analisa kunjungan institusi ke museum</p>
        </div>
    </div>

    <!-- Toolbar & Filter Periode (satu panel) -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            @php
                $hariIni = \Carbon\Carbon::today();
                $aktifMulai = $startDate;
                $aktifSampai = $endDate;
                $modeSemua = $semuaPeriode ?? false;
                $queryTambahan = request('kategori') ? ['kategori' => request('kategori')] : [];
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
                <a href="{{ url('/kunjungan/statistik') }}?{{ http_build_query(array_merge(['periode' => 'semua'], $queryTambahan)) }}" class="btn btn-sm rounded-pill {{ $modeSemua ? 'btn-primary' : 'btn-outline-secondary' }}">Semua</a>
                @foreach ($presetPeriode as $labelPreset => $rentangPreset)
                    <a href="{{ url('/kunjungan/statistik') }}?{{ http_build_query(array_merge(['start_date' => $rentangPreset[0], 'end_date' => $rentangPreset[1]], $queryTambahan)) }}"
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
                <form action="{{ url('/kunjungan/statistik') }}" method="GET" class="d-flex flex-wrap align-items-end gap-2">
                    <div>
                        <label for="filterKategori" class="form-label small fw-bold mb-1">Kategori</label>
                        <select id="filterKategori" class="form-select" name="kategori">
                            <option value="" {{ empty($kategori) ? 'selected' : '' }}>Semua Kategori</option>
                            <option value="paud" {{ $kategori == 'paud' ? 'selected' : '' }}>PA, RA, KB /Paud</option>
                            <option value="sd" {{ $kategori == 'sd' ? 'selected' : '' }}>SD</option>
                            <option value="smp" {{ $kategori == 'smp' ? 'selected' : '' }}>SMP</option>
                            <option value="sma" {{ $kategori == 'sma' ? 'selected' : '' }}>SMA</option>
                            <option value="wna" {{ $kategori == 'wna' ? 'selected' : '' }}>WNA</option>
                            <option value="umum" {{ $kategori == 'umum' ? 'selected' : '' }}>Umum</option>
                            <option value="penelitian" {{ $kategori == 'penelitian' ? 'selected' : '' }}>Penelitian</option>
                        </select>
                    </div>
                    <div>
                        <label for="filterDari" class="form-label small fw-bold mb-1">Dari</label>
                        <input type="date" id="filterDari" class="form-control" name="start_date" value="{{ $aktifMulai }}">
                    </div>
                    <div>
                        <label for="filterSampai" class="form-label small fw-bold mb-1">Sampai</label>
                        <input type="date" id="filterSampai" class="form-control" name="end_date" value="{{ $aktifSampai }}">
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-check me-1"></i>Terapkan</button>
                </form>

                <div class="d-flex flex-wrap align-items-center gap-2 ms-lg-auto">
                    <button class="btn btn-success" onclick="exportInstitusi()">
                        <i class="fas fa-file-export me-1"></i>Export Excel
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    @if ($statistikPerKategori && $statistikPerKategori->count() > 0)
        <div class="row g-4 mb-4">
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #3b82f6, #1e40af);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Institusi</div>
                            <div class="summary-value">{{ $totalInstitusi ?? 0 }}</div>
                            <div class="small opacity-75">Institusi unik</div>
                        </div>
                        <i class="fas fa-building fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #10b981, #047857);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Kunjungan</div>
                            <div class="summary-value">{{ $totalKunjungan ?? 0 }}</div>
                            <div class="small opacity-75">Semua periode</div>
                        </div>
                        <i class="fas fa-calendar-check fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #8b5cf6, #6d28d9);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Total Kunjungan</div>
                            <div class="summary-value">{{ $totalKunjungan ?? 0 }}</div>
                            <div class="small opacity-75">Semua kategori</div>
                        </div>
                        <i class="fas fa-users fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-6">
                <div class="summary-card shadow-lg" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
                    <div class="d-flex align-items-center justify-content-between">
                        <div class="position-relative" style="z-index: 1;">
                            <div class="text-white-50">Kategori</div>
                            <div class="summary-value">{{ $statistikPerKategori->count() }}</div>
                            <div class="small opacity-75">Tipe institusi</div>
                        </div>
                        <i class="fas fa-layer-group fa-3x opacity-25"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Per Kategori -->
        @foreach ($statistikPerKategori as $kategori => $items)
            <div class="card border-0 shadow-sm kategori-table mb-4">
                <div class="kategori-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <div>
                            <i class="fas fa-layer-group me-2"></i>{{ $kategori === 'paud' ? 'PA, RA, KB /Paud' : strtoupper($kategori) }}
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <span class="badge bg-white text-primary">
                                <i class="fas fa-calendar-alt me-1"></i>
                                @if ($semuaPeriode ?? false)
                                    Periode: Semua Data
                                @else
                                    Periode:
                                    {{ \Carbon\Carbon::parse($startDate)->locale('id')->translatedFormat('j F Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($endDate)->locale('id')->translatedFormat('j F Y') }}
                                @endif
                            </span>
                            <span class="badge bg-white text-primary">{{ $items->count() }}
                                {{ $kategori === 'wna' ? 'negara' : 'institusi' }}</span>
                        </div>
                    </div>
                </div>
                <div class="table-responsive mb-0">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th width="5%">#</th>
                                <th>{{ $kategori === 'wna' ? 'Nama Negara' : 'Nama Institusi' }}</th>
                                <th class="text-center" width="15%">Kunjungan</th>
                                <th class="text-center" width="12%">Frekuensi</th>
                                <th class="text-center" width="15%">Rata-rata</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $index => $item)
                                <tr style="cursor:pointer" onclick="openDetailModal('{{ $kategori }}', '{{ htmlspecialchars($item->institusi, ENT_QUOTES) }}')">
                                    <td>
                                        <span class="badge bg-primary bg-opacity-75">{{ $index + 1 }}</span>
                                    </td>
                                    <td>{{ $item->institusi }}</td>
                                    <td class="text-center">
                                        <span class="badge bg-info bg-opacity-75">{{ $item->total_kunjungan ?? 0 }}</span>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge bg-success bg-opacity-75">{{ $item->frekuensi_kunjungan ?? 0 }}x</span>
                                    </td>
                                    <td class="text-center">
                                        <small
                                            class="text-muted">{{ number_format($item->rata_rata_per_kunjungan ?? 0, 1) }}</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach
    @else
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <i class="fas fa-info-circle me-2"></i>
            <strong>Belum ada data.</strong> <a href="{{ url('/kunjungan-hari-ini') }}" class="alert-link">Input data
                kunjungan</a> untuk melihat statistik.
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Detail Institusi Modal -->
    <div class="modal fade" id="detailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header bg-light">
                    <h5 class="modal-title mb-0">
                        <i class="fas fa-building me-2 text-primary"></i> <span id="detailInstitusiName">Nama Institusi</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-0">
                    <div id="detailLoading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="text-muted mt-2 mb-0">Memuat rincian...</p>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0" id="detailTable" style="display: none;">
                            <thead class="table-light">
                                <tr>
                                    <th width="10%">#</th>
                                    <th>Tanggal</th>
                                    <th class="text-center">Jumlah Kunjungan</th>
                                </tr>
                            </thead>
                            <tbody id="detailTableBody">
                                <!-- Data will be loaded via AJAX -->
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

@endsection

@push('scripts')
    <script>
        function exportInstitusi() {
            let url = '{{ url('/kunjungan/export-institusi') }}';
            const params = new URLSearchParams();
            if ('{{ $startDate }}') params.append('start_date', '{{ $startDate }}');
            if ('{{ $endDate }}') params.append('end_date', '{{ $endDate }}');
            // Jangan kirim parameter kategori - export semua kategori
            window.location.href = url + (params.toString() ? '?' + params : '');
        }

        function openDetailModal(kategori, institusi) {
            const startDate = '{{ $startDate }}';
            const endDate = '{{ $endDate }}';
            
            const formattedKategori = kategori === 'paud' ? 'PA, RA, KB /Paud' : kategori.toUpperCase();
            document.getElementById('detailInstitusiName').textContent = institusi + ' (' + formattedKategori + ')';
            
            document.getElementById('detailLoading').style.display = 'block';
            document.getElementById('detailTable').style.display = 'none';
            document.getElementById('detailTableBody').innerHTML = '';
            
            const detailModal = new bootstrap.Modal(document.getElementById('detailModal'));
            detailModal.show();

            const url = `{{ url('/kunjungan/statistik-detail') }}?kategori=${kategori}&institusi=${encodeURIComponent(institusi)}&start_date=${startDate}&end_date=${endDate}`;
            
            fetch(url, {
                headers: {
                    'Accept': 'application/json'
                }
            })
            .then(response => response.json())
            .then(data => {
                document.getElementById('detailLoading').style.display = 'none';
                document.getElementById('detailTable').style.display = 'table';
                
                if (data.success && data.data && data.data.length > 0) {
                    let html = '';
                    // Generate date formatter
                    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

                    data.data.forEach((row, index) => {
                        let dateStr = row.tanggal;
                        if(dateStr !== '-') {
                            const d = new Date(dateStr);
                            dateStr = `${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()}`;
                        }

                        html += `
                            <tr>
                                <td><span class="badge bg-primary bg-opacity-75">${index + 1}</span></td>
                                <td class="fw-medium">${dateStr}</td>
                                <td class="text-center"><span class="badge bg-info text-dark bg-opacity-50 fs-6 px-3 py-2">${row.jumlah}</span></td>
                            </tr>
                        `;
                    });
                    document.getElementById('detailTableBody').innerHTML = html;
                } else {
                    document.getElementById('detailTableBody').innerHTML = '<tr><td colspan="3" class="text-center py-4 text-muted">Tidak ada rincian yang ditemukan.</td></tr>';
                }
            })
            .catch(error => {
                console.error('Error fetching details:', error);
                document.getElementById('detailLoading').style.display = 'none';
                document.getElementById('detailTableBody').innerHTML = '<tr><td colspan="3" class="text-center py-4 text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Gagal memuat data.</td></tr>';
                document.getElementById('detailTable').style.display = 'table';
            });
        }
    </script>
@endpush
