@extends('layouts.app')

@section('title', 'Detail Peminjaman Ruang - Museum')
@section('breadcrumb', 'Detail Peminjaman Ruang')

@push('styles')
<style>
    .pr-header { background:linear-gradient(135deg,#1d4ed8,#1e3a8a); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:180px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="pr-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                style="width:64px;height:64px">
                <i class="fas fa-building fa-2x text-white"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ $peminjamanRuang->ruang?->nama_ruang ?? 'Ruang tidak diketahui' }}</h2>
                <p class="mb-0 opacity-90">
                    Peminjam: <strong>{{ $peminjamanRuang->peminjam?->nama ?? $peminjamanRuang->nama_peminjam ?? '-' }}</strong>
                    &nbsp;&bull;&nbsp;
                    {{ $peminjamanRuang->tanggal_pinjam?->format('d M Y') }}
                </p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="detail-section">
                <h5>Informasi Peminjaman</h5>
                <div class="detail-row">
                    <div class="detail-label">Peminjam</div>
                    <div class="detail-value">
                        @if($peminjamanRuang->peminjam_id)
                            <a href="{{ route('peminjam.show', $peminjamanRuang->peminjam_id) }}" class="text-decoration-none">
                                <strong>{{ $peminjamanRuang->peminjam?->nama }}</strong>
                            </a>
                        @else
                            {{ $peminjamanRuang->nama_peminjam ?? '-' }}
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">No HP</div>
                    <div class="detail-value">{{ $peminjamanRuang->peminjam?->no_hp ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Ruang</div>
                    <div class="detail-value">
                        @if($peminjamanRuang->ruang_id)
                            <a href="{{ route('ruang.show', $peminjamanRuang->ruang_id) }}" class="text-decoration-none">
                                <span class="badge bg-info text-dark fs-6">{{ $peminjamanRuang->ruang?->nama_ruang }}</span>
                            </a>
                            @if($peminjamanRuang->ruang?->lokasi)
                                <small class="text-muted ms-2">{{ $peminjamanRuang->ruang->lokasi }}</small>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Pinjam</div>
                    <div class="detail-value"><strong>{{ $peminjamanRuang->tanggal_pinjam?->format('d F Y') }}</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali (Jatuh Tempo)</div>
                    <div class="detail-value">{{ $peminjamanRuang->tanggal_kembali?->format('d F Y') ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali Aktual</div>
                    <div class="detail-value">
                        {{ $peminjamanRuang->tanggal_kembali_aktual?->format('d F Y') ?? '-' }}
                        @if($peminjamanRuang->hariTerlambat() > 0)
                            <span class="badge bg-danger ms-2">Terlambat {{ $peminjamanRuang->hariTerlambat() }} hari</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="badge bg-{{ $peminjamanRuang->status=='dikembalikan'?'success':'warning text-dark' }} fs-6 px-3 py-2">
                            {{ ucfirst($peminjamanRuang->status) }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="detail-section">
                <h5>Detail Peminjaman</h5>
                <div class="detail-row">
                    <div class="detail-label">Dasar Peminjaman</div>
                    <div class="detail-value">{{ $peminjamanRuang->dasar_peminjaman ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Keterangan</div>
                    <div class="detail-value">{{ $peminjamanRuang->keterangan ?? '-' }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="detail-section">
                <h5>Aksi</h5>
                @auth
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('peminjaman-ruang.cetak-bukti', $peminjamanRuang->id) }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-print me-2"></i>Cetak Bukti Peminjaman
                    </a>
                    <a href="{{ route('peminjaman-ruang.edit', $peminjamanRuang) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Data
                    </a>
                    <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('peminjaman-ruang.destroy', $peminjamanRuang) }}', '{{ $peminjamanRuang->peminjam?->nama ?? $peminjamanRuang->nama_peminjam }}')">
                        <i class="fas fa-trash me-2"></i>Hapus Data
                    </button>
                </div>
                @endauth
            </div>

            @if($peminjamanRuang->ruang)
            <div class="detail-section">
                <h5>Info Ruang</h5>
                <div class="detail-row">
                    <div class="detail-label">Nama</div>
                    <div class="detail-value">{{ $peminjamanRuang->ruang->nama_ruang }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kapasitas</div>
                    <div class="detail-value">{{ $peminjamanRuang->ruang->kapasitas ? number_format($peminjamanRuang->ruang->kapasitas).' orang' : '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Lokasi</div>
                    <div class="detail-value">{{ $peminjamanRuang->ruang->lokasi ?? '-' }}</div>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="deleteForm" method="POST">
                    @csrf @method('DELETE')
                    <div class="modal-body">
                        <p>Hapus data peminjaman atas nama <strong id="deleteItemName"></strong>?</p>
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
