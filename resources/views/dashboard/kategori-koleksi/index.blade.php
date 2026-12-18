@extends('layouts.app')

@section('title', 'Kategori Koleksi - Museum')
@section('breadcrumb', 'Kategori Koleksi')

@section('content')
    <x-page-header icon="fa-tags" title="Kategori Koleksi">
        Kelola master data koleksi museum &mdash; total {{ $totalKategori }} kategori
        <x-slot:actions>
            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modalKategori"
                data-kategori-mode="tambah">
                <i class="fas fa-plus me-2"></i>Tambah Kategori
            </button>
        </x-slot:actions>
    </x-page-header>

    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <form method="GET" action="{{ route('kategori-koleksi.index') }}">
                <div class="input-group" style="max-width:420px">
                    <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" name="search" value="{{ request('search') }}" placeholder="Cari nama kategori...">
                    <button type="submit" class="btn btn-outline-secondary">Cari</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($kategoris->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:6%">No</th>
                                <th style="width:49%">Nama Kategori</th>
                                <th style="width:25%">Jumlah Dipakai</th>
                                <th class="pe-4 text-center" style="width:20%;min-width:190px">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($kategoris as $kategori)
                            <tr>
                                <td class="ps-4">{{ ($kategoris->currentPage()-1)*$kategoris->perPage()+$loop->iteration }}</td>
                                <td><strong>{{ $kategori->nama }}</strong></td>
                                <td><span class="badge badge-tema-netral">{{ $kategori->koleksi_museums_count }}</span></td>
                                <td class="pe-4 text-center">
                                    <div class="d-flex justify-content-center gap-1">
                                        <button type="button" class="btn btn-aksi btn-aksi-edit" title="Edit"
                                            data-bs-toggle="modal" data-bs-target="#modalKategori" data-kategori-mode="edit"
                                            data-update-url="{{ route('kategori-koleksi.update', $kategori) }}" data-nama="{{ $kategori->nama }}"><i class="fas fa-edit"></i> Edit</button>
                                        <button type="button" class="btn btn-aksi btn-aksi-hapus" title="Hapus" data-delete-trigger data-delete-action="{{ route('kategori-koleksi.destroy', $kategori) }}" data-delete-name="kategori koleksi {{ $kategori->nama }}"><i class="fas fa-trash"></i> Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if($kategoris->hasPages())
                    <div class="card-footer bg-white border-0 py-3">{{ $kategoris->links('pagination::bootstrap-5') }}</div>
                @endif
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-tags', 'pesan' => 'Belum ada data kategori'])
                    @slot('aksi')
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalKategori" data-kategori-mode="tambah"><i class="fas fa-plus me-1"></i>Tambah Kategori Pertama</button>
                    @endslot
                @endcomponent
            @endif
        </div>
    </div>

    {{-- Modal tambah/edit kategori koleksi (form ke route store/update yang sama
         dengan halaman create/edit lama; halaman lama tetap tersedia) --}}
    <div class="modal fade" id="modalKategori" tabindex="-1" aria-labelledby="modalKategoriLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold" id="modalKategoriLabel">
                        <i class="fas fa-tag text-success me-2"></i><span id="modalKategoriJudul">{{ old('_modal_mode') === 'edit' ? 'Edit Kategori Koleksi' : 'Tambah Kategori Koleksi' }}</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>
                <form id="formKategori" method="POST" action="{{ old('_modal_action', route('kategori-koleksi.store')) }}">
                    @csrf
                    <input type="hidden" name="_method" id="methodKategori" value="PUT"{{ old('_modal_mode') === 'edit' ? '' : ' disabled' }}>
                    <input type="hidden" name="_modal_mode" id="modeKategori" value="{{ old('_modal_mode', 'tambah') }}">
                    <input type="hidden" name="_modal_action" id="aksiKategori" value="{{ old('_modal_action', route('kategori-koleksi.store')) }}">
                    <div class="modal-body">
                        <label for="namaKategori" class="form-label fw-bold">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="namaKategori"
                            name="nama" value="{{ old('nama') }}" placeholder="Contoh: Arkeologi" required>
                        @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal"><i class="fas fa-times me-1"></i>Batal</button>
                        <button type="submit" class="btn btn-success"><i class="fas fa-save me-1"></i><span id="submitKategoriLabel">{{ old('_modal_mode') === 'edit' ? 'Perbarui' : 'Simpan' }}</span></button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('modalKategori');
        const form = document.getElementById('formKategori');
        const methodInput = document.getElementById('methodKategori');
        const modeInput = document.getElementById('modeKategori');
        const aksiInput = document.getElementById('aksiKategori');
        const namaInput = document.getElementById('namaKategori');
        const judul = document.getElementById('modalKategoriJudul');
        const submitLabel = document.getElementById('submitKategoriLabel');
        const urlTambah = @json(route('kategori-koleksi.store'));

        modal.addEventListener('show.bs.modal', function (event) {
            const pemicu = event.relatedTarget;
            if (!pemicu) return; // dibuka ulang setelah error validasi: pertahankan isian lama
            if (pemicu.dataset.kategoriMode === 'edit') {
                judul.textContent = 'Edit Kategori Koleksi';
                submitLabel.textContent = 'Perbarui';
                form.action = pemicu.dataset.updateUrl;
                methodInput.disabled = false;
                modeInput.value = 'edit';
                aksiInput.value = pemicu.dataset.updateUrl;
                namaInput.value = pemicu.dataset.nama || '';
            } else {
                judul.textContent = 'Tambah Kategori Koleksi';
                submitLabel.textContent = 'Simpan';
                form.action = urlTambah;
                methodInput.disabled = true;
                modeInput.value = 'tambah';
                aksiInput.value = urlTambah;
                namaInput.value = '';
            }
            namaInput.classList.remove('is-invalid');
        });
        modal.addEventListener('shown.bs.modal', function () {
            namaInput.focus();
            namaInput.select();
        });

        @if ($errors->has('nama'))
            new bootstrap.Modal(modal).show();
        @endif
    })();
</script>
@endpush
