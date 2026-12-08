@extends('layouts.app')

@section('title', 'Detail Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Detail Peminjaman Koleksi')

@push('styles')
<style>
    .pk-header { background:linear-gradient(135deg,#1d4ed8,#1e3a8a); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:180px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-row:last-child { margin-bottom:0; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="pk-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                style="width:64px;height:64px">
                <i class="fas fa-box-open fa-2x text-white"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ $peminjamanKoleksi->koleksiMuseum?->nama_koleksi ?? 'Koleksi tidak diketahui' }}</h2>
                <p class="mb-0 opacity-90">
                    Peminjam: <strong>{{ $peminjamanKoleksi->peminjam?->nama ?? '-' }}</strong>
                    &nbsp;&bull;&nbsp;
                    {{ $peminjamanKoleksi->tanggal_peminjaman?->format('d M Y') }}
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
                        @if($peminjamanKoleksi->peminjam_id)
                            <a href="{{ route('peminjam.show', $peminjamanKoleksi->peminjam_id) }}" class="text-decoration-none">
                                <strong>{{ $peminjamanKoleksi->peminjam?->nama }}</strong>
                            </a>
                        @else
                            -
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">No HP</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->peminjam?->no_hp ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Koleksi</div>
                    <div class="detail-value">
                        @if($peminjamanKoleksi->koleksi_museum_id)
                            <a href="{{ route('koleksi-museum.show', $peminjamanKoleksi->koleksi_museum_id) }}" class="text-decoration-none">
                                <span class="badge bg-info text-dark fs-6">{{ $peminjamanKoleksi->koleksiMuseum?->nama_koleksi }}</span>
                            </a>
                            @if($peminjamanKoleksi->koleksiMuseum?->kategori)
                                <small class="text-muted ms-2">{{ $peminjamanKoleksi->koleksiMuseum->kategori->nama }}</small>
                            @endif
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Nomor Regis</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->nomor_regis ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Peminjaman</div>
                    <div class="detail-value"><strong>{{ $peminjamanKoleksi->tanggal_peminjaman?->format('d F Y') }}</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali (Jatuh Tempo)</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->tanggal_kembali?->format('d F Y') ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali Aktual</div>
                    <div class="detail-value">
                        {{ $peminjamanKoleksi->tanggal_kembali_aktual?->format('d F Y') ?? '-' }}
                        @if($peminjamanKoleksi->hariTerlambat() > 0)
                            <span class="badge bg-danger ms-2">Terlambat {{ $peminjamanKoleksi->hariTerlambat() }} hari</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="badge bg-{{ $peminjamanKoleksi->status=='dikembalikan'?'success':'warning text-dark' }} fs-6 px-3 py-2">
                            {{ ucfirst($peminjamanKoleksi->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="detail-section">
                <h5>Aksi</h5>
                @auth
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('peminjaman-koleksi.cetak-berita-acara', $peminjamanKoleksi->id) }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-print me-2"></i>Cetak Berita Acara
                    </a>
                    <a href="{{ route('peminjaman-koleksi.edit', $peminjamanKoleksi) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Data
                    </a>
                    <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('peminjaman-koleksi.destroy', $peminjamanKoleksi) }}', '{{ $peminjamanKoleksi->peminjam?->nama }}')">
                        <i class="fas fa-trash me-2"></i>Hapus Data
                    </button>
                </div>
                @endauth
            </div>

            @if($peminjamanKoleksi->koleksiMuseum)
            <div class="detail-section">
                <h5>Info Koleksi</h5>
                <div class="detail-row">
                    <div class="detail-label">Nama</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->koleksiMuseum->nama_koleksi }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->koleksiMuseum->kategori?->nama ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tahun</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->koleksiMuseum->tahun ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status Koleksi</div>
                    <div class="detail-value">{{ ucfirst($peminjamanKoleksi->koleksiMuseum->status) }}</div>
                </div>
            </div>
            @endif

            <div class="detail-section">
                <h5>Info Sistem</h5>
                <div class="detail-row">
                    <div class="detail-label">Dibuat</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Diperbarui</div>
                    <div class="detail-value">{{ $peminjamanKoleksi->updated_at->format('d M Y H:i') }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p>Apakah Anda yakin ingin menghapus data peminjaman koleksi milik: <strong id="deleteItemName"></strong>?</p>
                    <p class="text-danger small">Aksi ini tidak dapat dibatalkan!</p>
                </div>
                <div class="modal-footer">
                    <form id="deleteForm" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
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
