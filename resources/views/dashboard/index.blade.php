@extends('layouts.app')

@section('title', 'Dashboard — Museum Kartini')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>

    /* Quick action buttons */
    .quick-action {
        display: flex; align-items: center; gap: 1rem;
        padding: 1rem 1.25rem;
        border-radius: var(--radius-md);
        border: 1px solid var(--museum-border);
        background: #fff;
        text-decoration: none;
        color: var(--museum-text);
        transition: all .2s;
        height: 100%;
    }

    .quick-action:hover {
        border-color: var(--museum-gold);
        background: var(--museum-gold-pale);
        transform: translateY(-2px);
        box-shadow: var(--shadow-md);
        color: var(--museum-brown);
    }

    .quick-action-icon {
        width: 46px; height: 46px;
        border-radius: var(--radius-sm);
        display: flex; align-items: center; justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .quick-action-label { font-size: .75rem; color: var(--museum-text-muted); }
    .quick-action-title { font-weight: 600; font-size: .9rem; margin: 0; }

    .chart-container { min-height: 280px; position: relative; padding: 1rem; }

    /* Section title decoration */
    .section-title {
        font-family: 'Playfair Display', serif;
        font-size: 1.05rem;
        font-weight: 700;
        color: var(--museum-brown);
        display: flex; align-items: center; gap: .6rem;
        margin-bottom: 1rem;
    }

    .section-title::after {
        content: '';
        flex: 1; height: 1px;
        background: var(--museum-border);
    }
</style>
@endpush

@section('content')

    {{-- Stat Cards --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="stat-card stat-brown shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
                </div>
                <div class="stat-label">Kunjungan Hari Ini</div>
                <div class="stat-value">{{ $kunjunganHariIni ?? 0 }}</div>
                <div class="stat-sub"><i class="fas fa-arrow-up me-1"></i>orang</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-gold shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="stat-label">Total Kunjungan</div>
                <div class="stat-value">{{ $totalKunjungan ?? 0 }}</div>
                <div class="stat-sub">Semua waktu</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-teal shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-user-friends"></i></div>
                </div>
                <div class="stat-label">Data Peminjam</div>
                <div class="stat-value">{{ \App\Models\Peminjam::count() }}</div>
                <div class="stat-sub">Terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="stat-card stat-amber shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-monument"></i></div>
                </div>
                <div class="stat-label">Koleksi Museum</div>
                <div class="stat-value">{{ \App\Models\KoleksiMuseum::count() }}</div>
                <div class="stat-sub">Koleksi</div>
            </div>
        </div>
    </div>

    {{-- Stat Cards Operasional (F11) --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-amber shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-monument"></i></div>
                </div>
                <div class="stat-label">Total Koleksi Museum</div>
                <div class="stat-value">{{ $totalKoleksiMuseum ?? 0 }}</div>
                <div class="stat-sub">Koleksi terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-blue shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-book"></i></div>
                </div>
                <div class="stat-label">Total Koleksi Buku</div>
                <div class="stat-value">{{ $totalKoleksiBuku ?? 0 }}</div>
                <div class="stat-sub">Judul buku terdaftar</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-teal shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-hand-holding"></i></div>
                </div>
                <div class="stat-label">Peminjaman Aktif</div>
                <div class="stat-value">{{ $peminjamanAktif ?? 0 }}</div>
                <div class="stat-sub">Ruang {{ $peminjamanAktifPerJenis['ruang'] ?? 0 }} &bull; Koleksi {{ $peminjamanAktifPerJenis['koleksi'] ?? 0 }} &bull; Buku {{ $peminjamanAktifPerJenis['buku'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-rose shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-exclamation-triangle"></i></div>
                </div>
                <div class="stat-label">Peminjaman Terlambat</div>
                <div class="stat-value">{{ $peminjamanTerlambat ?? 0 }}</div>
                <div class="stat-sub">Ruang {{ $peminjamanTerlambatPerJenis['ruang'] ?? 0 }} &bull; Koleksi {{ $peminjamanTerlambatPerJenis['koleksi'] ?? 0 }} &bull; Buku {{ $peminjamanTerlambatPerJenis['buku'] ?? 0 }}</div>
            </div>
        </div>
        <div class="col-6 col-md-4 col-lg">
            <div class="stat-card stat-purple shadow-sm">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div class="stat-icon"><i class="fas fa-users"></i></div>
                </div>
                <div class="stat-label">Total Peminjam</div>
                <div class="stat-value">{{ $totalPeminjam ?? 0 }}</div>
                <div class="stat-sub">Peminjam terdaftar</div>
            </div>
        </div>
    </div>

    <div class="row g-4">

        {{-- Chart Card --}}
        <div class="col-lg-8">
            <div class="card h-100">
                <div class="card-top-bar"></div>
                <div class="card-header d-flex justify-content-between align-items-center">
                    <div class="section-title mb-0 me-auto" style="font-size:.95rem">
                        <i class="fas fa-chart-area text-museum-gold"></i>
                        Grafik Kunjungan 30 Hari Terakhir
                    </div>
                    <div class="btn-group btn-group-sm ms-3">
                        <button type="button" class="btn btn-primary active" id="btnTotal"
                            onclick="switchChartView('total')">
                            <i class="fas fa-chart-line me-1"></i>Total
                        </button>
                        <button type="button" class="btn btn-outline-secondary" id="btnKategori"
                            onclick="switchChartView('kategori')">
                            <i class="fas fa-layer-group me-1"></i>Per Kategori
                        </button>
                    </div>
                </div>
                <div class="card-body chart-container">
                    @if ($chartData->count() > 0)
                        <canvas id="visitorsChart"></canvas>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-chart-area fa-3x mb-3" style="color:var(--museum-gold-pale)"></i>
                            <p class="text-muted">Tidak ada data kunjungan untuk ditampilkan</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Quick Actions --}}
        <div class="col-lg-4">
            <div class="card">
                <div class="card-top-bar"></div>
                <div class="card-header">
                    <div class="section-title mb-0" style="font-size:.95rem">
                        <i class="fas fa-bolt text-museum-gold"></i>
                        Aksi Cepat
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        <div class="col-12">
                            <a href="{{ route('kunjungan.hari-ini') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:var(--museum-gold-pale)">
                                    <i class="fas fa-calendar-plus" style="color:#a07020"></i>
                                </div>
                                <div>
                                    <div class="quick-action-label">Tambah</div>
                                    <div class="quick-action-title">Kunjungan Hari Ini</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="{{ route('peminjam.create') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:var(--museum-cream-dark)">
                                    <i class="fas fa-user-plus" style="color:var(--museum-brown-mid)"></i>
                                </div>
                                <div>
                                    <div class="quick-action-label">Daftarkan</div>
                                    <div class="quick-action-title">Peminjam Baru</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="{{ route('peminjaman-ruang.create') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:var(--museum-gold-pale)">
                                    <i class="fas fa-key" style="color:var(--museum-brown-light)"></i>
                                </div>
                                <div>
                                    <div class="quick-action-label">Catat</div>
                                    <div class="quick-action-title">Peminjaman Ruang</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-12">
                            <a href="{{ route('peminjaman-buku.create') }}" class="quick-action">
                                <div class="quick-action-icon" style="background:var(--museum-cream-dark)">
                                    <i class="fas fa-book-open" style="color:#a07020"></i>
                                </div>
                                <div>
                                    <div class="quick-action-label">Catat</div>
                                    <div class="quick-action-title">Peminjaman Buku</div>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Hidden JSON Data --}}
    <script type="application/json" id="chartDataJson">
        {!! $chartData->toJson() !!}
    </script>
    <script type="application/json" id="categoryChartDataJson">
        {!! $categoryChartData->toJson() !!}
    </script>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
let currentChart = null;
let currentView  = 'total';
const museumGold  = 'rgba(201,151,58,1)';
const museumBrown = 'rgba(61,31,14,1)';

const rawChartData    = JSON.parse(document.getElementById('chartDataJson')?.textContent || '[]');
const rawCategoryData = JSON.parse(document.getElementById('categoryChartDataJson')?.textContent || '[]');

const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#fff',
            titleColor: 'var(--museum-brown)',
            bodyColor: '#666',
            borderColor: 'rgba(201,151,58,.3)',
            borderWidth: 1,
            padding: 12,
            displayColors: false,
        }
    },
    scales: {
        x: {
            grid: { display: false },
            border: { display: false },
            ticks: { font: { size: 11 }, color: '#9ca3af', maxTicksLimit: 10 }
        },
        y: {
            grid: { color: 'rgba(0,0,0,.04)' },
            border: { display: false, dash: [4,4] },
            ticks: { font: { size: 11 }, color: '#9ca3af', stepSize: 1 },
            beginAtZero: true
        }
    }
};

function switchChartView(view) {
    currentView = view;
    document.getElementById('btnTotal').className    = view === 'total'    ? 'btn btn-primary btn-sm' : 'btn btn-outline-secondary btn-sm';
    document.getElementById('btnKategori').className = view === 'kategori' ? 'btn btn-primary btn-sm' : 'btn btn-outline-secondary btn-sm';
    renderChart();
}

function renderChart() {
    const canvas = document.getElementById('visitorsChart');
    if (!canvas) return;

    if (currentChart) currentChart.destroy();

    if (currentView === 'total') {
        const labels = rawChartData.map(d => d.tanggal);
        const values = rawChartData.map(d => d.total);

        currentChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data: values,
                    borderColor: museumGold,
                    backgroundColor: 'rgba(201,151,58,.08)',
                    borderWidth: 2.5,
                    fill: true,
                    tension: .4,
                    pointBackgroundColor: museumGold,
                    pointRadius: 4,
                    pointHoverRadius: 6,
                }]
            },
            options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: false } } }
        });
    } else {
        const categories = [...new Set(rawCategoryData.map(d => d.kategori))];
        const dates      = [...new Set(rawCategoryData.map(d => d.tanggal))].sort();
        const colors     = ['#c9973a','#3d1f0e','#0f766e','#d97706','#7c3aed','#be185d'];

        const datasets = categories.map((cat, i) => ({
            label: cat,
            data: dates.map(date => {
                const found = rawCategoryData.find(d => d.tanggal === date && d.kategori === cat);
                return found ? found.total : 0;
            }),
            borderColor: colors[i % colors.length],
            backgroundColor: colors[i % colors.length] + '20',
            borderWidth: 2, fill: false, tension: .35, pointRadius: 3,
        }));

        currentChart = new Chart(canvas, {
            type: 'line',
            data: { labels: dates, datasets },
            options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: true, position: 'top', labels: { boxWidth: 12, font: { size: 11 } } } } }
        });
    }
}

document.addEventListener('DOMContentLoaded', renderChart);
</script>
@endpush
