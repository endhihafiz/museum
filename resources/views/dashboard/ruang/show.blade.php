@extends('layouts.app')

@section('title', 'Detail Ruang - ' . $ruang->nama_ruang)
@section('breadcrumb', 'Detail Ruang')

@push('styles')
<style>
    .ruang-header { background:linear-gradient(135deg,#0891b2,#0e7490); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:160px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
    .status-badge { font-size:.78rem; padding:.3em .7em; border-radius:20px; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('ruang.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="ruang-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                style="width:64px;height:64px">
                <i class="fas fa-door-open fa-2x text-white"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ $ruang->nama_ruang }}</h2>
                <p class="mb-0 opacity-90">
                    @if($ruang->kapasitas) <i class="fas fa-users me-1"></i>Kapasitas: {{ number_format($ruang->kapasitas) }} orang &nbsp; @endif
                    @if($ruang->lokasi) <i class="fas fa-map-marker-alt me-1"></i>{{ $ruang->lokasi }} @endif
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="detail-section">
                <h5>Informasi Ruang</h5>
                <div class="detail-row">
                    <div class="detail-label">Nama Ruang</div>
                    <div class="detail-value">{{ $ruang->nama_ruang }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kapasitas</div>
                    <div class="detail-value">{{ $ruang->kapasitas ? number_format($ruang->kapasitas) . ' orang' : '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $ruang->lokasi ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @php $statusRuang = $ruang->statusSaatIni(); @endphp
                        <span class="badge bg-{{ $statusRuang['warna'] }}{{ $statusRuang['warna'] === 'warning' ? ' text-dark' : '' }} status-badge">{{ $statusRuang['label'] }}</span>
                    </div>
                </div>
            </div>

            @if($ruang->peminjamanRuangs->count() > 0)
            <div class="detail-section">
                <h5><i class="fas fa-history text-info me-2"></i>Riwayat Peminjaman</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($ruang->peminjamanRuangs as $pr)
                            <tr>
                                <td>{{ $pr->peminjam?->nama ?? $pr->nama_peminjam ?? '-' }}</td>
                                <td>{{ $pr->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                                <td>{{ $pr->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                <td><span class="badge bg-{{ $pr->status=='dikembalikan'?'success':'warning text-dark' }}">{{ ucfirst($pr->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>

        <div class="col-lg-4">
            <div class="detail-section">
                <h5>Aksi</h5>
                @auth @if(auth()->user()->isAdmin())
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('ruang.edit', $ruang) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Ruang
                    </a>
                    <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('ruang.destroy', $ruang) }}', '{{ $ruang->nama_ruang }}')">
                        <i class="fas fa-trash me-2"></i>Hapus Ruang
                    </button>
                </div>
                @endif @endauth
            </div>
            <div class="detail-section">
                <h5>Statistik</h5>
                <div class="detail-row">
                    <div class="detail-label">Total Dipinjam</div>
                    <div class="detail-value"><strong>{{ $ruang->peminjamanRuangs->count() }}x</strong></div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <div class="modal-body">
                        <p>Hapus ruang <strong id="deleteItemName"></strong>?</p>
                        <p class="text-danger small">Aksi ini tidak dapat dibatalkan!</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function openDeleteModal(action, name) {
        document.getElementById('deleteForm').action = action;
        document.getElementById('deleteItemName').textContent = name;
        new bootstrap.Modal(document.getElementById('deleteModal')).show();
    }
</script>
@endpush

