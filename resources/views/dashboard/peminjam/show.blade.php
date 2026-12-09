@extends('layouts.app')

@section('title', 'Detail Peminjam - ' . $peminjam->nama)
@section('breadcrumb', 'Detail Peminjam')

@push('styles')
<style>
    .profile-header { background: linear-gradient(135deg, #7c3aed, #5b21b6); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:180px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('peminjam.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="profile-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white text-primary d-flex align-items-center justify-content-center"
                style="width:64px;height:64px;font-size:1.5rem;font-weight:700;">
                {{ strtoupper(substr($peminjam->nama, 0, 2)) }}
            </div>
            <div>
                <h2 class="mb-1">{{ $peminjam->nama }}</h2>
                <p class="mb-0 opacity-90">{{ $peminjam->email ?? 'Tidak ada email' }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="detail-section">
                <h5>Informasi Peminjam</h5>
                <div class="detail-row">
                    <div class="detail-label">Nama</div>
                    <div class="detail-value">{{ $peminjam->nama }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Instansi</div>
                    <div class="detail-value">{{ $peminjam->instansi ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Email</div>
                    <div class="detail-value">{{ $peminjam->email ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">No HP</div>
                    <div class="detail-value">{{ $peminjam->no_hp ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Alamat</div>
                    <div class="detail-value">{{ $peminjam->alamat ?? '-' }}</div>
                </div>
            </div>

            {{-- Riwayat Peminjaman Ruang --}}
            @if($peminjam->peminjamanRuangs->count() > 0)
            <div class="detail-section">
                <h5><i class="fas fa-door-open text-primary me-2"></i>Riwayat Peminjaman Ruang</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Ruang</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjam->peminjamanRuangs as $pr)
                            <tr>
                                <td>{{ $pr->ruang?->nama_ruang ?? '-' }}</td>
                                <td>{{ $pr->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                                <td><span class="badge {{ $pr->status == 'dikembalikan' ? 'badge-tema-positif' : 'badge-tema-peringatan' }}">{{ ucfirst($pr->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            {{-- Riwayat Peminjaman Buku --}}
            @if($peminjam->peminjamanBukus->count() > 0)
            <div class="detail-section">
                <h5><i class="fas fa-book text-success me-2"></i>Riwayat Peminjaman Buku</h5>
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Judul Buku</th>
                                <th>Tanggal Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($peminjam->peminjamanBukus as $pb)
                            <tr>
                                <td>{{ $pb->koleksiBuku?->judul ?? '-' }}</td>
                                <td>{{ $pb->tanggal_pinjam?->format('d M Y') ?? '-' }}</td>
                                <td><span class="badge {{ $pb->status == 'dikembalikan' ? 'badge-tema-positif' : 'badge-tema-peringatan' }}">{{ ucfirst($pb->status) }}</span></td>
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
                @auth
                    <div class="d-flex flex-column gap-2">
                        <a href="{{ route('peminjam.edit', $peminjam) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Peminjam
                        </a>
                        <button type="button" class="btn btn-danger"
                            onclick="openDeleteModal('{{ route('peminjam.destroy', $peminjam) }}', '{{ $peminjam->nama }}')">
                            <i class="fas fa-trash me-2"></i>Hapus Peminjam
                        </button>
                    </div>
                @endauth
            </div>
            <div class="detail-section">
                <h5>Statistik</h5>
                <div class="detail-row">
                    <div class="detail-label">Peminjaman Ruang</div>
                    <div class="detail-value"><strong>{{ $peminjam->peminjamanRuangs->count() }}</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Peminjaman Buku</div>
                    <div class="detail-value"><strong>{{ $peminjam->peminjamanBukus->count() }}</strong></div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Peminjaman Koleksi</div>
                    <div class="detail-value"><strong>{{ $peminjam->peminjamanKoleksis->count() }}</strong></div>
                </div>
            </div>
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
                        <p>Hapus peminjam <strong id="deleteItemName"></strong>?</p>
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
