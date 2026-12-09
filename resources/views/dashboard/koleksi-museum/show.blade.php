@extends('layouts.app')

@section('title', 'Detail Koleksi - ' . $koleksiMuseum->nama_koleksi)
@section('breadcrumb', 'Detail Koleksi Museum')

@push('styles')
<style>
    .koleksi-header { background:linear-gradient(135deg,#d97706,#92400e); color:white; padding:2rem; border-radius:12px; margin-bottom:2rem; }
    .detail-section { background:white; border:1px solid #e5e7eb; border-radius:8px; padding:1.5rem; margin-bottom:1.5rem; }
    .detail-section h5 { font-weight:700; color:#1f2937; margin-bottom:1rem; padding-bottom:.75rem; border-bottom:2px solid #e5e7eb; }
    .detail-row { display:grid; grid-template-columns:160px 1fr; gap:1rem; margin-bottom:1rem; }
    .detail-label { font-weight:600; color:#6b7280; font-size:.95rem; }
    .detail-value { color:#1f2937; font-size:.95rem; }
</style>
@endpush

@section('content')
    <div class="mb-3">
        <a href="{{ route('koleksi-museum.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
    </div>

    <div class="koleksi-header">
        <div class="d-flex align-items-center gap-3">
            <div class="rounded-circle bg-white bg-opacity-25 d-flex align-items-center justify-content-center"
                style="width:64px;height:64px">
                <i class="fas fa-landmark fa-2x text-white"></i>
            </div>
            <div>
                <h2 class="mb-1">{{ $koleksiMuseum->nama_koleksi }}</h2>
                <p class="mb-0 opacity-90">{{ $koleksiMuseum->kategori?->nama ?? 'Tanpa kategori' }} &bull; {{ $koleksiMuseum->tahun ?? '-' }}</p>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="detail-section">
                <h5>Foto Koleksi</h5>
                @if($koleksiMuseum->foto)
                    <img src="{{ asset('storage/' . $koleksiMuseum->foto) }}" alt="Foto {{ $koleksiMuseum->nama_koleksi }}"
                        class="img-fluid rounded w-100" style="max-height:420px;object-fit:cover">
                @else
                    <div class="text-center py-5 rounded" style="background:#fef3c7;color:#92400e">
                        <i class="fas fa-landmark fa-3x mb-2"></i>
                        <p class="mb-0">Belum ada foto koleksi</p>
                    </div>
                @endif
            </div>
            <div class="detail-section">
                <h5>Informasi Koleksi</h5>
                <div class="detail-row">
                    <div class="detail-label">Nama Koleksi</div>
                    <div class="detail-value">{{ $koleksiMuseum->nama_koleksi }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Nomor Registrasi</div>
                    <div class="detail-value">{{ $koleksiMuseum->nomor_registrasi ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kategori</div>
                    <div class="detail-value">{{ $koleksiMuseum->kategori?->nama ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Kondisi</div>
                    <div class="detail-value">{{ $koleksiMuseum->kondisi ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Lokasi Simpan</div>
                    <div class="detail-value">{{ $koleksiMuseum->lokasi_simpan ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Asal Perolehan</div>
                    <div class="detail-value">{{ $koleksiMuseum->asal_perolehan ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Tahun</div>
                    <div class="detail-value">{{ $koleksiMuseum->tahun ?? '-' }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        @php $sc = match($koleksiMuseum->status){ 'dipamerkan'=>'badge-tema-positif','dipinjam'=>'badge-tema-peringatan','disimpan'=>'badge-tema-abu',default=>'badge-tema-abu'}; @endphp
                        <span class="badge {{ $sc }}">{{ ucfirst($koleksiMuseum->status) }}</span>
                    </div>
                </div>
                @if($koleksiMuseum->deskripsi)
                <div class="detail-row">
                    <div class="detail-label">Deskripsi</div>
                    <div class="detail-value">{{ $koleksiMuseum->deskripsi }}</div>
                </div>
                @endif
            </div>

            @if($koleksiMuseum->peminjamanKoleksis->count() > 0)
            <div class="detail-section">
                <h5><i class="fas fa-history text-warning me-2"></i>Riwayat Peminjaman</h5>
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
                            @foreach($koleksiMuseum->peminjamanKoleksis as $p)
                            <tr>
                                <td>{{ $p->peminjam?->nama ?? $p->peminjam ?? '-' }}</td>
                                <td>{{ $p->tanggal_peminjaman?->format('d M Y') }}</td>
                                <td>{{ $p->tanggal_kembali?->format('d M Y') ?? '-' }}</td>
                                <td><span class="badge {{ $p->status=='dikembalikan' ? 'badge-tema-positif' : 'badge-tema-peringatan' }}">{{ ucfirst($p->status) }}</span></td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @endif

            <div class="detail-section">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom:2px solid #e5e7eb">
                    <h5 class="mb-0 pb-0" style="border-bottom:none"><i class="fas fa-tools text-info me-2"></i>Riwayat Perawatan</h5>
                    <a href="{{ route('perawatan-koleksi.create', ['koleksi_museum_id' => $koleksiMuseum->id]) }}" class="btn btn-sm btn-success">
                        <i class="fas fa-plus me-1"></i>Tambah Perawatan
                    </a>
                </div>
                @if($koleksiMuseum->perawatanKoleksis->count() > 0)
                <div class="table-responsive">
                    <table class="table table-sm table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Tanggal</th>
                                <th>Jenis Perawatan</th>
                                <th>Petugas</th>
                                <th>Catatan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($koleksiMuseum->perawatanKoleksis as $perawatan)
                            <tr>
                                <td>{{ $perawatan->tanggal_perawatan?->format('d M Y') }}</td>
                                <td>{{ $perawatan->jenis_perawatan }}</td>
                                <td>{{ $perawatan->petugas }}</td>
                                <td>{{ $perawatan->catatan ?? '-' }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @else
                <p class="text-muted mb-0">Belum ada riwayat perawatan untuk koleksi ini.</p>
                @endif
            </div>
        </div>

        <div class="col-lg-4">
            <div class="detail-section">
                <h5>Aksi</h5>
                @auth @if(auth()->user()->isAdmin())
                <div class="d-flex flex-column gap-2">
                    <a href="{{ route('koleksi-museum.edit', $koleksiMuseum) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i>Edit Koleksi
                    </a>
                    <button type="button" class="btn btn-danger"
                        onclick="openDeleteModal('{{ route('koleksi-museum.destroy', $koleksiMuseum) }}', '{{ $koleksiMuseum->nama_koleksi }}')">
                        <i class="fas fa-trash me-2"></i>Hapus Koleksi
                    </button>
                </div>
                @endif @endauth
            </div>
            <div class="detail-section">
                <h5>Info Sistem</h5>
                <div class="detail-row">
                    <div class="detail-label">Ditambahkan</div>
                    <div class="detail-value">{{ $koleksiMuseum->created_at->format('d M Y H:i') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Diperbarui</div>
                    <div class="detail-value">{{ $koleksiMuseum->updated_at->format('d M Y H:i') }}</div>
                </div>
                <div class="detail-row">
                    <div class="detail-label">Total Dipinjam</div>
                    <div class="detail-value"><strong>{{ $koleksiMuseum->peminjamanKoleksis->count() }}x</strong></div>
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
                        <p>Hapus koleksi <strong id="deleteItemName"></strong>?</p>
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
