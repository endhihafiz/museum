@extends('layouts.app')

@section('title', 'Data Ruang - Museum')
@section('breadcrumb', 'Data Ruang')

@push('styles')
<style>
    .summary-card { border-radius:12px; padding:1.25rem 1.5rem; color:white; position:relative; overflow:hidden; transition:all .25s ease; }
    .summary-card:hover { transform:translateY(-4px); box-shadow:0 10px 24px rgba(0,0,0,.12)!important; }
    .summary-card::before { content:""; position:absolute; top:-45%; right:-15%; width:180px; height:180px; background:rgba(255,255,255,.08); border-radius:50%; }
    .summary-value { font-size:1.75rem; font-weight:700; margin:.35rem 0; }
    .status-badge { font-size:.78rem; padding:.3em .7em; border-radius:20px; }
</style>
@endpush

@section('content')
    <!-- Header -->
    <x-page-header icon="fa-door-open" title="Data Ruang">
        Kelola data ruang yang tersedia di museum
        <x-slot:actions>
            @auth @if(auth()->user()->isAdmin())
                <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalRuang"
                    data-ruang-mode="tambah">
                    <i class="fas fa-plus me-2"></i>Tambah Ruang
                </button>
            @endif @endauth
        </x-slot:actions>
    </x-page-header>

    <!-- Stat Card -->
    <div class="row mb-4">
        <div class="col-md-4 col-sm-6">
            <div class="summary-card shadow-sm" style="background:linear-gradient(135deg,#0c2b21,#0e7a55)">
                <div class="d-flex justify-content-between align-items-center">
                    <div style="z-index:1;position:relative">
                        <div class="text-white-50">Total Ruang</div>
                        <div class="summary-value">{{ $totalRuang }}</div>
                        <div class="small opacity-75">Tersedia</div>
                    </div>
                    <i class="fas fa-building fa-2x opacity-25"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter & Search -->
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <div class="row g-3 align-items-center">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                        <input type="text" class="form-control border-start-0" id="searchInput"
                            placeholder="Cari nama ruang, lokasi..." onkeyup="searchTable()">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="perPageSelect" onchange="changePerPage(this.value)">
                        <option value="10" {{ request('per_page',10)==10?'selected':'' }}>10/halaman</option>
                        <option value="25" {{ request('per_page')==25?'selected':'' }}>25/halaman</option>
                        <option value="50" {{ request('per_page')==50?'selected':'' }}>50/halaman</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($ruangs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" id="dataTable">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:30%">Nama Ruang</th>
                                <th style="width:13%">Kapasitas</th>
                                <th style="width:22%">Lokasi</th>
                                <th style="width:15%">Status</th>
                                <th class="pe-4 text-center" style="width:15%;min-width:190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ruangs as $ruang)
                            <tr onclick="window.location='{{ route('ruang.show', $ruang) }}'" style="cursor:pointer">
                                <td class="ps-4">{{ ($ruangs->currentPage()-1)*$ruangs->perPage()+$loop->iteration }}</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center"
                                            style="width:36px;height:36px;flex-shrink:0">
                                            <i class="fas fa-door-open" style="font-size:.85rem"></i>
                                        </div>
                                        <strong>{{ $ruang->nama_ruang }}</strong>
                                    </div>
                                </td>
                                <td>
                                    @if($ruang->kapasitas)
                                        <span class="badge badge-tema-netral">{{ number_format($ruang->kapasitas) }} orang</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td><small class="text-muted">{{ $ruang->lokasi ?? '-' }}</small></td>
                                <td>
                                    @php $statusRuang = $ruang->statusSaatIni(); @endphp
                                    <span class="badge {{ $statusRuang['kelas'] }} status-badge">{{ $statusRuang['label'] }}</span>
                                </td>
                                <td class="pe-4 text-center" onclick="event.stopPropagation()">
                                    <div class="d-flex justify-content-center gap-1">
                                        @auth @if(auth()->user()->isAdmin())
                                            <button type="button" class="btn btn-aksi btn-aksi-edit" title="Edit"
                                                data-bs-toggle="modal" data-bs-target="#modalRuang" data-ruang-mode="edit"
                                                data-update-url="{{ route('ruang.update', $ruang) }}"
                                                data-nama-ruang="{{ $ruang->nama_ruang }}"
                                                data-kapasitas="{{ $ruang->kapasitas }}"
                                                data-lokasi="{{ $ruang->lokasi }}"
                                                data-aktif="{{ $ruang->aktif ? '1' : '0' }}">
                                                <i class="fas fa-edit"></i> Edit
                                            </button>
                                            <button type="button" class="btn btn-aksi btn-aksi-hapus"
                                                data-delete-trigger data-delete-action="{{ route('ruang.destroy', $ruang) }}" data-delete-name="ruang {{ $ruang->nama_ruang }}"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        @endif @endauth
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($ruangs->hasPages())
                    <div class="card-footer bg-white border-0 py-3">
                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <div class="text-muted small">
                                Menampilkan <strong>{{ $ruangs->firstItem() }}</strong> sampai
                                <strong>{{ $ruangs->lastItem() }}</strong> dari <strong>{{ $ruangs->total() }}</strong> ruang
                            </div>
                            {{ $ruangs->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-door-open', 'pesan' => 'Belum ada data ruang'])
                    @slot('aksi')
                        @auth
                            @if (auth()->user()->isAdmin())
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal"
                                    data-bs-target="#modalRuang" data-ruang-mode="tambah">
                                    <i class="fas fa-plus me-1"></i>Tambah Ruang Pertama
                                </button>
                            @endif
                        @endauth
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>

    {{-- Modal tambah/edit ruang (form ke route store/update yang sama dengan
         halaman create/edit lama; halaman lama tetap tersedia) --}}
    @auth @if(auth()->user()->isAdmin())
    <div class="modal fade" id="modalRuang" tabindex="-1" aria-labelledby="modalRuangLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalRuangLabel">
                        <i class="fas fa-door-open text-success me-2"></i><span id="modalRuangJudul">{{ old('_modal_mode') === 'edit' ? 'Edit Ruang' : 'Tambah Ruang' }}</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formRuang" method="POST" action="{{ old('_modal_action', route('ruang.store')) }}">
                    @csrf
                    <input type="hidden" name="_method" id="methodRuang" value="PUT"{{ old('_modal_mode') === 'edit' ? '' : ' disabled' }}>
                    <input type="hidden" name="_modal_mode" id="modeRuang" value="{{ old('_modal_mode', 'tambah') }}">
                    <input type="hidden" name="_modal_action" id="aksiRuang" value="{{ old('_modal_action', route('ruang.store')) }}">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="namaRuang" class="form-label fw-bold">Nama Ruang <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama_ruang') is-invalid @enderror" id="namaRuang"
                                name="nama_ruang" value="{{ old('nama_ruang') }}"
                                placeholder="Contoh: Ruang Pameran Utama, Ruang Seminar A..." required>
                            @error('nama_ruang') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="kapasitasRuang" class="form-label fw-bold">Kapasitas (orang)</label>
                                <input type="number" class="form-control @error('kapasitas') is-invalid @enderror"
                                    id="kapasitasRuang" name="kapasitas" value="{{ old('kapasitas') }}"
                                    placeholder="Contoh: 50" min="1">
                                @error('kapasitas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="lokasiRuang" class="form-label fw-bold">Lokasi / Lantai</label>
                                <input type="text" class="form-control @error('lokasi') is-invalid @enderror"
                                    id="lokasiRuang" name="lokasi" value="{{ old('lokasi') }}"
                                    placeholder="Contoh: Lantai 1, Gedung Timur">
                                @error('lokasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mb-1">
                            <label for="aktifRuang" class="form-label fw-bold">Status Ruang</label>
                            <select class="form-select @error('aktif') is-invalid @enderror" id="aktifRuang" name="aktif">
                                <option value="1" {{ old('aktif', '1') == '1' ? 'selected' : '' }}>Aktif — dapat dipinjam</option>
                                <option value="0" {{ old('aktif') == '0' ? 'selected' : '' }}>Nonaktif — dalam perawatan / tidak dapat dipinjam</option>
                            </select>
                            @error('aktif') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            <div class="form-text">Ruang nonaktif tidak muncul di pilihan ruang saat membuat peminjaman baru dan tidak dapat dipinjam.</div>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Batal</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i><span id="submitRuangLabel">{{ old('_modal_mode') === 'edit' ? 'Perbarui' : 'Simpan' }}</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif @endauth

    <!-- Modal Hapus -->
@endsection

@push('scripts')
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
</script>
@endpush

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('modalRuang');
        if (!modal) return;
        const form = document.getElementById('formRuang');
        const methodInput = document.getElementById('methodRuang');
        const modeInput = document.getElementById('modeRuang');
        const aksiInput = document.getElementById('aksiRuang');
        const namaInput = document.getElementById('namaRuang');
        const kapasitasInput = document.getElementById('kapasitasRuang');
        const lokasiInput = document.getElementById('lokasiRuang');
        const aktifInput = document.getElementById('aktifRuang');
        const judul = document.getElementById('modalRuangJudul');
        const submitLabel = document.getElementById('submitRuangLabel');
        const urlTambah = @json(route('ruang.store'));

        modal.addEventListener('show.bs.modal', function (event) {
            const pemicu = event.relatedTarget;
            if (!pemicu) return; // dibuka ulang setelah error validasi: pertahankan isian lama
            if (pemicu.dataset.ruangMode === 'edit') {
                judul.textContent = 'Edit Ruang';
                submitLabel.textContent = 'Perbarui';
                form.action = pemicu.dataset.updateUrl;
                methodInput.disabled = false;
                modeInput.value = 'edit';
                aksiInput.value = pemicu.dataset.updateUrl;
                namaInput.value = pemicu.dataset.namaRuang || '';
                kapasitasInput.value = pemicu.dataset.kapasitas || '';
                lokasiInput.value = pemicu.dataset.lokasi || '';
                aktifInput.value = pemicu.dataset.aktif || '1';
            } else {
                judul.textContent = 'Tambah Ruang';
                submitLabel.textContent = 'Simpan';
                form.action = urlTambah;
                methodInput.disabled = true;
                modeInput.value = 'tambah';
                aksiInput.value = urlTambah;
                namaInput.value = '';
                kapasitasInput.value = '';
                lokasiInput.value = '';
                aktifInput.value = '1';
            }
            form.querySelectorAll('.is-invalid').forEach(function (el) { el.classList.remove('is-invalid'); });
        });
        modal.addEventListener('shown.bs.modal', function () {
            namaInput.focus();
            namaInput.select();
        });

        @if ($errors->any())
            new bootstrap.Modal(modal).show();
        @endif
    })();
</script>
@endpush
