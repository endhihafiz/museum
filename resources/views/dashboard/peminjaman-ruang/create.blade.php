@extends('layouts.app')

@section('title', 'Tambah Peminjaman Ruang - Museum')
@section('breadcrumb', 'Tambah Peminjaman Ruang')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <x-page-header layout="flex" icon="fa-plus-circle" title="Tambah Peminjaman Ruang">
            Isi formulir untuk menambahkan data peminjaman ruang
            <x-slot:actions>
                <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Kembali
                </a>
            </x-slot:actions>
        </x-page-header>

        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('peminjaman-ruang.store') }}" method="POST">
                    @csrf
                    {{-- Peminjaman baru selalu berstatus Dipinjam; status
                         diubah lewat Edit / tombol Kembalikan di daftar. --}}
                    <input type="hidden" name="status" value="dipinjam">

                    <div class="row">
                        <!-- Peminjam -->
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
                            <div class="form-text">
                                Peminjam belum terdaftar?
                                <a href="{{ route('peminjam.create') }}" target="_blank">Tambah peminjam baru</a>
                            </div>
                        </div>

                        <!-- Ruang -->
                        <div class="col-md-6 mb-4">
                            <label for="ruang_id" class="form-label fw-bold">
                                <i class="fas fa-door-open text-info me-1"></i>Ruang <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('ruang_id') is-invalid @enderror"
                                id="ruang_id" name="ruang_id" required>
                                <option value="">-- Pilih Ruang --</option>
                                @foreach($ruangs as $r)
                                    <option value="{{ $r->id }}" {{ old('ruang_id')==$r->id?'selected':'' }}>
                                        {{ $r->nama_ruang }} {{ $r->lokasi ? '('.$r->lokasi.')' : '' }}
                                        {{ $r->kapasitas ? '- Kap. '.$r->kapasitas.' org' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('ruang_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="row">
                        <!-- Tanggal Pinjam -->
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_pinjam" class="form-label fw-bold">
                                <i class="fas fa-calendar text-danger me-1"></i>Tanggal Peminjaman <span class="text-danger">*</span>
                            </label>
                            <input type="date" class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                                id="tanggal_pinjam" name="tanggal_pinjam"
                                value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                            @error('tanggal_pinjam') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Tanggal Kembali -->
                        <div class="col-md-6 mb-4">
                            <label for="tanggal_kembali" class="form-label fw-bold">
                                <i class="fas fa-calendar-check text-success me-1"></i>Tanggal Kembali (Jatuh Tempo)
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
                            @error('tanggal_kembali') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <!-- Dasar Peminjaman -->
                    <div class="mb-4">
                        <label for="dasar_peminjaman" class="form-label fw-bold">
                            <i class="fas fa-file-signature text-info me-1"></i>Dasar Peminjaman <span class="text-danger">*</span>
                        </label>
                        <textarea class="form-control @error('dasar_peminjaman') is-invalid @enderror"
                            id="dasar_peminjaman" name="dasar_peminjaman" rows="3"
                            placeholder="Contoh: Surat tugas, agenda kegiatan, acara seminar..."
                            required>{{ old('dasar_peminjaman') }}</textarea>
                        @error('dasar_peminjaman') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-bold">
                            <i class="fas fa-sticky-note text-warning me-1"></i>Keterangan
                        </label>
                        <textarea class="form-control @error('keterangan') is-invalid @enderror"
                            id="keterangan" name="keterangan" rows="2"
                            placeholder="Catatan tambahan (opsional)">{{ old('keterangan') }}</textarea>
                        @error('keterangan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('peminjaman-ruang.index') }}" class="btn btn-secondary">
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
            const pinjam = document.getElementById('tanggal_pinjam');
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
