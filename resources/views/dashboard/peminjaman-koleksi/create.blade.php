@extends('layouts.app')

@section('title', 'Tambah Peminjaman Koleksi - Museum')
@section('breadcrumb', 'Tambah Peminjaman Koleksi')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <x-page-header layout="flex" icon="fa-plus-circle" title="Tambah Peminjaman Koleksi">
            Catat peminjaman koleksi museum
            <x-slot:actions>
                <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </x-slot:actions>
        </x-page-header>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-koleksi.store') }}" method="POST">
                    @csrf
                    {{-- Peminjaman baru selalu berstatus Dipinjam; status
                         diubah lewat Edit / tombol Kembalikan di daftar. --}}
                    <input type="hidden" name="status" value="dipinjam">

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="peminjam_id" class="form-label fw-bold">
                                <i class="fas fa-user text-primary me-1"></i>Peminjam <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('peminjam_id') is-invalid @enderror"
                                id="peminjam_id" name="peminjam_id" required>
                                <option value="">-- Pilih Peminjam --</option>
                                @foreach($peminjams as $p)
                                    <option value="{{ $p->id }}" {{ old('peminjam_id')==$p->id?'selected':'' }}>
                                        {{ $p->nama }}{{ $p->instansi ? ' — '.$p->instansi : '' }} {{ $p->no_hp ? '('.$p->no_hp.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('peminjam_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="col-md-6 mb-4">
                            <label for="koleksi_museum_id" class="form-label fw-bold">
                                <i class="fas fa-landmark text-warning me-1"></i>Koleksi Museum <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('koleksi_museum_id') is-invalid @enderror"
                                id="koleksi_museum_id" name="koleksi_museum_id" required>
                                <option value="">-- Pilih Koleksi --</option>
                                @foreach($koleksiMuseums as $k)
                                    <option value="{{ $k->id }}" {{ old('koleksi_museum_id')==$k->id?'selected':'' }}>
                                        {{ $k->nama_koleksi }}{{ $k->nomor_registrasi ? ' — No. Reg: '.$k->nomor_registrasi : '' }} {{ $k->kategori ? '('.$k->kategori->nama.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('koleksi_museum_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_peminjaman" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror"
                                id="tanggal_peminjaman" name="tanggal_peminjaman"
                                value="{{ old('tanggal_peminjaman', date('Y-m-d')) }}" required>
                            @error('tanggal_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_kembali" class="form-label fw-bold">
                                <i class="fas fa-calendar-times text-warning me-1"></i>Tanggal Kembali (Jatuh Tempo)
                            </label>
                            <input type="date" class="form-control @error('tanggal_kembali') is-invalid @enderror"
                                id="tanggal_kembali" name="tanggal_kembali"
                                value="{{ old('tanggal_kembali') }}">
                            <div class="d-flex flex-wrap gap-1 mt-2" aria-label="Isi cepat tanggal kembali">
                                @foreach([7, 14, 30] as $hari)
                                    <button type="button" class="btn btn-sm rounded-pill" style="border:1px solid #0e7a55;color:#0e7a55"
                                        data-tambah-hari="{{ $hari }}" title="Tanggal kembali {{ $hari }} hari dari tanggal peminjaman">+{{ $hari }} hari</button>
                                @endforeach
                            </div>
                            <div class="form-text">Jatuh tempo pengembalian (opsional).</div>
                            @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-koleksi.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-1"></i>Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Tombol cepat +7/+14/+30 hari: tanggal kembali = tanggal peminjaman
    // (atau hari ini bila kosong) ditambah jumlah hari tersebut.
    document.querySelectorAll('[data-tambah-hari]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const pinjam = document.getElementById('tanggal_peminjaman');
            const kembali = document.getElementById('tanggal_kembali');
            let dasar = new Date();
            if (pinjam && pinjam.value) {
                const bagian = pinjam.value.split('-').map(Number);
                const parsed = new Date(bagian[0], bagian[1] - 1, bagian[2]);
                if (!isNaN(parsed)) dasar = parsed;
            }
            dasar.setDate(dasar.getDate() + parseInt(btn.dataset.tambahHari, 10));
            const pad = n => String(n).padStart(2, '0');
            kembali.value = dasar.getFullYear() + '-' + pad(dasar.getMonth() + 1) + '-' + pad(dasar.getDate());
            kembali.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });
</script>
@endpush
