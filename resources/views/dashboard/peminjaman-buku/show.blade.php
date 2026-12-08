@extends('layouts.app')

@section('title', 'Detail Peminjaman Buku - Museum')
@section('breadcrumb', 'Detail Peminjaman Buku')

@push('styles')
<style>
    .peminjaman-header { background:linear-gradient(135deg,#059669,#065f46); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:180px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('peminjaman-buku.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="peminjaman-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                style="width:64px;height:64px">
                <i class="fas fa-book fa-2x text-white"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ $peminjamanBuku->koleksiBuku?->judul ?? 'Buku tidak diketahui' }}</h2>
                <p class="mb-0 opacity-90">
                    Peminjam: <strong>{{ $peminjamanBuku->peminjam?->nama ?? '-' }}</strong>
                    &nbsp;&bull;&nbsp;
                    Tgl Pinjam: {{ $peminjamanBuku->tanggal_pinjam?->format('d M Y') }}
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
                        <a href="{{ route('peminjam.show', $peminjamanBuku->peminjam_id) }}" class="text-decoration-none">
                            {{ $peminjamanBuku->peminjam?->nama ?? '-' }}
                        </a>
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">No HP</div>
                    <div class="detail-value">{{ $peminjamanBuku->peminjam?->no_hp ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Judul Buku</div>
                    <div class="detail-value"><strong>{{ $peminjamanBuku->koleksiBuku?->judul ?? '-' }}</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Penulis</div>
                    <div class="detail-value">{{ $peminjamanBuku->koleksiBuku?->penulis ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Pinjam</div>
                    <div class="detail-value">{{ $peminjamanBuku->tanggal_pinjam?->format('d F Y') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali (Jatuh Tempo)</div>
                    <div class="detail-value">{{ $peminjamanBuku->tanggal_kembali?->format('d F Y') ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tanggal Kembali Aktual</div>
                    <div class="detail-value">
                        {{ $peminjamanBuku->tanggal_kembali_aktual?->format('d F Y') ?? '-' }}
                        @if($peminjamanBuku->hariTerlambat() > 0)
                            <span class="badge bg-danger ms-2">Terlambat {{ $peminjamanBuku->hariTerlambat() }} hari</span>
                        @endif
                    </div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        <span class="badge bg-{{ $peminjamanBuku->status=='dikembalikan'?'success':'warning text-dark' }} fs-6 px-3 py-2">
                            {{ $peminjamanBuku->status=='dikembalikan' ? 'Sudah Dikembalikan' : 'Sedang Dipinjam' }}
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
                    <a href="{{ route('peminjaman-buku.edit', $peminjamanBuku) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Peminjaman
                    </a>
                    <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('peminjaman-buku.destroy', $peminjamanBuku) }}', '{{ $peminjamanBuku->peminjam?->nama }}')">
                        <i class="fas fa-trash me-2"></i>Hapus Data
                    </button>
                </div>
                @endauth
            </div>
            <div class="detail-section">
                <h5>Info Buku</h5>
                <div class="detail-row">
                    <div class="detail-label">Penerbit</div>
                    <div class="detail-value">{{ $peminjamanBuku->koleksiBuku?->penerbit ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tahun Terbit</div>
                    <div class="detail-value">{{ $peminjamanBuku->koleksiBuku?->tahun_terbit ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">ISBN</div>
                    <div class="detail-value">{{ $peminjamanBuku->koleksiBuku?->isbn ?? '-' }}</div>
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
