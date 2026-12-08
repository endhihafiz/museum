@extends('layouts.app')

@section('title', 'Kunjungan Hari Ini - Museum')
@section('breadcrumb', 'Kunjungan Hari Ini')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/kunjungan-hari-ini.css') }}">
@endpush

@section('content')
    @php
        $data = \App\Models\Kunjungan::hariIni()->first();
    @endphp

    <!-- Header dengan Kartu Tanggal -->
    <div class="row mb-4 align-items-center">
        <div class="col-lg-6">
            <h2 class="fw-bold mb-2">
                Kunjungan Hari Ini
            </h2>
            <p class="text-muted mb-0">Data kunjungan yang berkunjung pada hari ini</p>
        </div>
        <div class="col-lg-6">
            <div class="date-hero-card">
                <div class="date-hero-tile" aria-hidden="true">
                    <div class="date-hero-tile-band">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('MMM YYYY') }}</div>
                    <div class="date-hero-tile-day">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD') }}</div>
                </div>
                <div class="date-hero-info">
                    <span class="date-hero-badge"><span class="date-hero-badge-dot"></span>Hari Ini</span>
                    <div class="date-hero-dayname">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd') }}</div>
                    <div class="date-hero-fulldate">{{ \Carbon\Carbon::now()->locale('id')->isoFormat('DD MMMM YYYY') }}</div>
                </div>
                <div class="date-hero-total">
                    <div class="date-hero-total-label">Total Pengunjung</div>
                    <div class="date-hero-total-value">{{ number_format($data->total ?? 0, 0, ',', '.') }}</div>
                    <div class="date-hero-total-sub">orang hari ini</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Add Section -->
    @auth
            <div class="card mb-4 border-0 shadow-sm">
                <div class="card-header bg-white border-0 py-3 cursor-pointer"
                    onclick="document.getElementById('toggleBtn').click()" style="cursor: pointer;">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-plus text-primary"></i>
                            <h5 class="mb-0 fw-bold">Tambah Kunjungan</h5>
                        </div>
                        <button class="btn btn-sm btn-light" type="button" id="toggleBtn" data-bs-toggle="collapse"
                            data-bs-target="#quickAddCollapse" onclick="event.stopPropagation()">
                            <i class="fas fa-chevron-down" id="toggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="quickAddCollapse">
                    <div class="card-body">
                        @php
                            $categories = [
                                ['key' => 'paud', 'label' => 'PA, RA, KB /Paud', 'color' => 'primary', 'icon' => 'child'],
                                ['key' => 'sd', 'label' => 'SD', 'color' => 'success', 'icon' => 'graduation-cap'],
                                ['key' => 'smp', 'label' => 'SMP', 'color' => 'info', 'icon' => 'book'],
                                ['key' => 'sma', 'label' => 'SMA', 'color' => 'warning', 'icon' => 'book-open'],
                                ['key' => 'wna', 'label' => 'WNA', 'color' => 'danger', 'icon' => 'globe'],
                                ['key' => 'umum', 'label' => 'Umum', 'color' => 'secondary', 'icon' => 'users'],
                                ['key' => 'penelitian', 'label' => 'Penelitian', 'color' => 'dark', 'icon' => 'flask'],
                            ];
                        @endphp
                        <x-quick-add-categories :categories="$categories" />
                    </div>
                </div>
            </div>
    @endauth

    <!-- Data Table -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white border-0 py-3">
            <h5 class="mb-0 fw-bold">
                Data Kunjungan
            </h5>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0" id="dataTable">
                    <thead class="table-light">
                        <tr>
                            <th class="text-center fw-bold" style="width: 16%">PA, RA, KB /Paud</th>
                            <th class="text-center fw-bold" style="width: 9%">SD</th>
                            <th class="text-center fw-bold" style="width: 9%">SMP</th>
                            <th class="text-center fw-bold" style="width: 9%">SMA</th>
                            <th class="text-center fw-bold" style="width: 9%">WNA</th>
                            <th class="text-center fw-bold" style="width: 9%">Umum</th>
                            <th class="text-center fw-bold" style="width: 11%">Penelitian</th>
                            <th class="text-center fw-bold" style="width: 9%">Gratis</th>
                            <th class="text-center fw-bold" style="width: 8%">Total</th>
                            @auth
                                <th class="text-center fw-bold" style="width: 11%">Aksi</th>
                            @endauth
                        </tr>
                    </thead>
                    <tbody id="dataTableBody">
                        @if ($data)
                            <tr data-id="{{ $data->id }}" data-tanggal="{{ $data->tanggal }}">
                                @foreach (['paud', 'sd', 'smp', 'sma', 'wna', 'umum', 'penelitian'] as $category)
                                    <td class="text-center" id="data-{{ $category }}">
                                        <x-kunjungan-table-cell :value="$data->$category" :category="$category" :tanggal="$data->tanggal" />
                                    </td>
                                @endforeach
                                <td class="text-center" id="data-gratis">
                                    <x-kunjungan-table-cell :value="$data->gratis" category="gratis" :tanggal="$data->tanggal"
                                        type="gratis" />
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary rounded-pill fs-6 px-3 py-2"
                                        id="data-total">{{ $data->total }}</span>
                                </td>
                                @auth
                                    <td class="text-center">
                                        <button class="btn btn-sm btn-outline-warning" type="button" data-bs-toggle="tooltip"
                                            data-bs-placement="left" title="Untuk mengedit, klik angka pada tabel">
                                            <i class="fas fa-info-circle me-1"></i>Cara Edit
                                        </button>
                                    </td>
                                @endauth
                            </tr>
                        @else
                            <tr id="emptyRow">
                                <td colspan="{{ auth()->check() ? '10' : '9' }}" class="text-center py-5">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3 opacity-50"></i>
                                        <h5>Belum Ada Data</h5>
                                        <p>Gunakan tombol <strong>Tambah Kunjungan</strong> di atas untuk menambahkan
                                            kunjungan
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Input Institusi -->
    <div class="modal fade" id="institusiModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0" id="institusiModalHeader">
                    <h5 class="modal-title fw-bold" id="institusiModalTitle">
                        <i class="fas fa-school me-2"></i><span id="institusiModalLabel">Input Institusi</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="institusi-kategori">

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-primary me-1"></i><span id="institusiFormLabel">Nama
                                Institusi</span> *
                        </label>
                        <input type="text" class="form-control" id="institusi-nama"
                            placeholder="Nama Institusi" required>
                        <div class="form-text" id="institusiFormText">Nama lengkap sekolah/institusi/organisasi</div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-users text-success me-1"></i>Jumlah Kunjungan *
                        </label>
                        <input type="number" class="form-control" id="institusi-jumlah" value="1" min="1"
                            required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-primary" id="institusiSubmitBtn" onclick="submitInstitusi()">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Kunjungan Gratis -->
    <div class="modal fade" id="gratisModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header border-0 bg-success bg-opacity-10">
                    <h5 class="modal-title fw-bold">
                        Tambah Kunjungan Gratis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-building text-info me-1"></i>Institusi *
                        </label>
                        <input type="text" class="form-control" id="gratis-institusi"
                            placeholder="Contoh: Kepolisian, Kabupaten, Sekolah XYZ" required>
                        <small class="text-muted">Nama institusi/lembaga kunjungan</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold"><i class="fas fa-users text-success me-1"></i>Jumlah *</label>
                        <input type="number" class="form-control" id="gratis-jumlah" value="1" min="1"
                            required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="button" class="btn btn-success" onclick="submitGratis()">
                        <i class="fas fa-save me-1"></i>Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('components.kunjungan-modal')
    @include('components.detail-category-modal')

@endsection

@push('scripts')
    <script>
        // Set auth check for JavaScript
        window.isAuthenticated = {{ auth()->check() ? 'true' : 'false' }};
    </script>
    <script src="{{ asset('js/kunjungan-hari-ini.js') }}"></script>
