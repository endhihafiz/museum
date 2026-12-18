@extends('layouts.app')

@section('title', 'Dashboard — Museum Kartini')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>


    /* Hero sapaan dashboard style baru */
    .dash-hero {
        background: linear-gradient(120deg, #0c2b21 0%, #0e7a55 62%, #12b981 100%);
        border-radius: 26px; color: #fff;
        padding: 1.9rem 2rem; margin-bottom: 1.25rem;
        position: relative; overflow: hidden;
        box-shadow: 0 16px 40px rgba(12,122,85,.28);
    }
    .dash-hero::after {
        content: ''; position: absolute; right: -70px; top: -90px;
        width: 280px; height: 280px; border-radius: 50%;
        background: rgba(255,255,255,.09);
    }
    .dash-hero h2 { font-size: 1.65rem; font-weight: 800; letter-spacing: -.02em; margin: 0 0 .35rem; position: relative; z-index: 1; }
    .dash-hero p { margin: 0; color: rgba(255,255,255,.82); font-size: .92rem; position: relative; z-index: 1; }
    .dash-hero .dash-hero-date {
        display: inline-flex; align-items: center; gap: .45rem;
        background: rgba(255,255,255,.16); border: 1px solid rgba(255,255,255,.25);
        padding: .32rem .85rem; border-radius: 999px;
        font-size: .78rem; font-weight: 600; margin-bottom: .9rem; position: relative; z-index: 1;
    }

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
        font-family: 'Inter', sans-serif;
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


    {{-- Hero sapaan --}}
    <div class="dash-hero">
        <span class="dash-hero-date"><i class="fas fa-calendar-day"></i>{{ now()->locale('id')->translatedFormat('l, d F Y') }}</span>
        <h2>Halo, {{ auth()->user()->name ?? 'Admin' }}</h2>
        <p>Ringkasan operasional Museum Kartini hari ini: kunjungan, koleksi, dan peminjaman dalam satu pandangan.</p>
    </div>

    {{-- Stat Cards --}}

    <div class="row g-3 mb-4">
        <x-stat-card col="col-6 col-md-6" color="brown" icon="fa-calendar-day" label="Kunjungan Hari Ini" :value="$kunjunganHariIni ?? 0">
            <i class="fas fa-arrow-up me-1"></i>orang
        </x-stat-card>
        <x-stat-card col="col-6 col-md-6" color="gold" icon="fa-users" label="Total Kunjungan" :value="$totalKunjungan ?? 0">
            Semua waktu
        </x-stat-card>
    </div>

    {{-- Stat Cards Operasional (F11) --}}
    <div class="row g-3 mb-4">
        <x-stat-card col="col-6 col-md-4 col-lg" color="amber" icon="fa-monument" label="Total Koleksi Museum" :value="$totalKoleksiMuseum ?? 0" :href="route('koleksi-museum.index')">
            Koleksi terdaftar
        </x-stat-card>
        <x-stat-card col="col-6 col-md-4 col-lg" color="brown" icon="fa-book" label="Total Koleksi Buku" :value="$totalKoleksiBuku ?? 0" :href="route('koleksi-buku.index')">
            Judul buku terdaftar
        </x-stat-card>
        <x-stat-card col="col-6 col-md-4 col-lg" color="green" icon="fa-hand-holding" label="Peminjaman Aktif" :value="$peminjamanAktif ?? 0">
            <a href="{{ route('peminjaman-ruang.index', ['tab' => 'aktif']) }}">Ruang {{ $peminjamanAktifPerJenis['ruang'] ?? 0 }}</a> &bull; <a href="{{ route('peminjaman-koleksi.index', ['tab' => 'aktif']) }}">Koleksi {{ $peminjamanAktifPerJenis['koleksi'] ?? 0 }}</a> &bull; <a href="{{ route('peminjaman-buku.index', ['tab' => 'aktif']) }}">Buku {{ $peminjamanAktifPerJenis['buku'] ?? 0 }}</a>
        </x-stat-card>
        <x-stat-card col="col-6 col-md-4 col-lg" color="bata" icon="fa-exclamation-triangle" label="Peminjaman Terlambat" :value="$peminjamanTerlambat ?? 0">
            <a href="{{ route('peminjaman-ruang.index', ['tab' => 'aktif']) }}">Ruang {{ $peminjamanTerlambatPerJenis['ruang'] ?? 0 }}</a> &bull; <a href="{{ route('peminjaman-koleksi.index', ['tab' => 'aktif']) }}">Koleksi {{ $peminjamanTerlambatPerJenis['koleksi'] ?? 0 }}</a> &bull; <a href="{{ route('peminjaman-buku.index', ['tab' => 'aktif']) }}">Buku {{ $peminjamanTerlambatPerJenis['buku'] ?? 0 }}</a>
        </x-stat-card>
        <x-stat-card col="col-6 col-md-4 col-lg" color="krem" icon="fa-users" label="Total Peminjam" :value="$totalPeminjam ?? 0" :href="route('peminjam.index')">
            Peminjam terdaftar
        </x-stat-card>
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
                                    <i class="fas fa-calendar-plus" style="color:#0e7a55"></i>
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
                                    <i class="fas fa-book-open" style="color:#0e7a55"></i>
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
{{-- Chart.js lokal via Vite (entry khusus dashboard) --}}
@vite(['resources/js/dashboard-chart.js'])
<script>
let currentChart = null;
let currentView  = 'total';
const museumGold  = 'rgba(14,159,110,1)';
const museumBrown = 'rgba(12,43,33,1)';

const rawChartData    = JSON.parse(document.getElementById('chartDataJson')?.textContent || '[]');
const rawCategoryData = JSON.parse(document.getElementById('categoryChartDataJson')?.textContent || '[]');

const chartDefaults = {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
        legend: { display: false },
        tooltip: {
            backgroundColor: '#0c2b21',
            titleColor: '#a7f3d0',
            titleFont: { size: 11, weight: '600' },
            bodyColor: '#fff',
            bodyFont: { size: 13, weight: '700' },
            borderWidth: 0,
            cornerRadius: 12,
            padding: 12,
            displayColors: false,
            callbacks: { label: (item) => item.parsed.y + ' pengunjung' },
        }
    },
    interaction: { mode: 'index', intersect: false },
    animation: { duration: 700, easing: 'easeOutQuart' },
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

        const ctx = canvas.getContext('2d');
        const grad = ctx.createLinearGradient(0, 0, 0, canvas.clientHeight || 300);
        grad.addColorStop(0, 'rgba(18,185,129,.38)');
        grad.addColorStop(1, 'rgba(18,185,129,.02)');

        currentChart = new Chart(canvas, {
            type: 'line',
            data: {
                labels,
                datasets: [{
                    data: values,
                    borderColor: museumGold,
                    backgroundColor: grad,
                    borderWidth: 3,
                    fill: true,
                    tension: .45,
                    pointRadius: 0,
                    pointHoverRadius: 6,
                    pointHoverBackgroundColor: '#fff',
                    pointHoverBorderColor: museumGold,
                    pointHoverBorderWidth: 3,
                }]
            },
            options: { ...chartDefaults, plugins: { ...chartDefaults.plugins, legend: { display: false } } }
        });
    } else {
        const categories = [...new Set(rawCategoryData.map(d => d.kategori))];
        const dates      = [...new Set(rawCategoryData.map(d => d.tanggal))].sort();
        const colors     = ['#0e9f6e','#0c2b21','#34d399','#f59e0b','#38bdf8','#a78bfa'];

        const datasets = categories.map((cat, i) => ({
            label: cat,
            data: dates.map(date => {
                const found = rawCategoryData.find(d => d.tanggal === date && d.kategori === cat);
                return found ? found.total : 0;
            }),
            borderColor: colors[i % colors.length],
            backgroundColor: colors[i % colors.length] + '20',
            borderWidth: 2.5, fill: false, tension: .4, pointRadius: 0, pointHoverRadius: 5, pointHoverBackgroundColor: '#fff', pointHoverBorderWidth: 2.5,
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
