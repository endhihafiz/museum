@extends('layouts.app')

@section('title', 'Edit Koleksi Museum - Museum')
@section('breadcrumb', 'Edit Koleksi Museum')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="fw-bold mb-2 page-title"><i class="fas fa-edit page-title-icon"></i>Edit Koleksi Museum</h2>
                <p class="text-muted mb-0">Perbarui data koleksi museum</p>
            </div>
            <a href="{{ route('koleksi-museum.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
        <div class="card border-0 shadow-sm">
            <div class="card-body p-4">
                <form action="{{ route('koleksi-museum.update', $koleksiMuseum) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <div class="row">
                        <div class="col-md-8 mb-4">
                            <label for="nama_koleksi" class="form-label fw-bold">
                                <i class="fas fa-landmark text-warning me-1"></i>Nama Koleksi <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control @error('nama_koleksi') is-invalid @enderror"
                                id="nama_koleksi" name="nama_koleksi"
                                value="{{ old('nama_koleksi', $koleksiMuseum->nama_koleksi) }}" required>
                            @error('nama_koleksi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4 mb-4">
                            <label for="tahun" class="form-label fw-bold">
                                <i class="fas fa-calendar text-info me-1"></i>Tahun
                            </label>
                            <input type="number" class="form-control @error('tahun') is-invalid @enderror"
                                id="tahun" name="tahun"
                                value="{{ old('tahun', $koleksiMuseum->tahun) }}"
                                min="1" max="{{ date('Y') }}">
                            @error('tahun') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="kategori_id" class="form-label fw-bold">
                                <i class="fas fa-tag text-primary me-1"></i>Kategori
                            </label>
                            <select class="form-select @error('kategori_id') is-invalid @enderror"
                                id="kategori_id" name="kategori_id">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach($kategoris as $kategori)
                                    <option value="{{ $kategori->id }}" {{ old('kategori_id', $koleksiMuseum->kategori_id)==$kategori->id?'selected':'' }}>{{ $kategori->nama }}</option>
                                @endforeach
                            </select>
                            @error('kategori_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            @if(auth()->user()->isAdmin())
                                <div class="form-text"><a href="{{ route('kategori-koleksi.index') }}">Kelola kategori</a></div>
                            @endif
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="status" class="form-label fw-bold">
                                <i class="fas fa-info-circle text-success me-1"></i>Status <span class="text-danger">*</span>
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                <option value="dipamerkan" {{ old('status',$koleksiMuseum->status)=='dipamerkan'?'selected':'' }}>Dipamerkan</option>
                                <option value="dipinjam"   {{ old('status',$koleksiMuseum->status)=='dipinjam'?'selected':'' }}>Dipinjam</option>
                                <option value="disimpan"   {{ old('status',$koleksiMuseum->status)=='disimpan'?'selected':'' }}>Disimpan</option>
                            </select>
                            @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="nomor_registrasi" class="form-label fw-bold">
                                <i class="fas fa-hashtag text-info me-1"></i>Nomor Registrasi
                            </label>
                            <input type="text" class="form-control @error('nomor_registrasi') is-invalid @enderror"
                                id="nomor_registrasi" name="nomor_registrasi"
                                value="{{ old('nomor_registrasi', $koleksiMuseum->nomor_registrasi) }}"
                                placeholder="Contoh: REG-001">
                            @error('nomor_registrasi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="kondisi" class="form-label fw-bold">
                                <i class="fas fa-heartbeat text-danger me-1"></i>Kondisi
                            </label>
                            <input type="text" class="form-control @error('kondisi') is-invalid @enderror"
                                id="kondisi" name="kondisi"
                                value="{{ old('kondisi', $koleksiMuseum->kondisi) }}"
                                placeholder="Contoh: Baik, Rusak ringan, Perlu restorasi...">
                            @error('kondisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label for="lokasi_simpan" class="form-label fw-bold">
                                <i class="fas fa-map-marker-alt text-success me-1"></i>Lokasi Simpan
                            </label>
                            <input type="text" class="form-control @error('lokasi_simpan') is-invalid @enderror"
                                id="lokasi_simpan" name="lokasi_simpan"
                                value="{{ old('lokasi_simpan', $koleksiMuseum->lokasi_simpan) }}"
                                placeholder="Contoh: Gudang A, Lemari 3...">
                            @error('lokasi_simpan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6 mb-4">
                            <label for="asal_perolehan" class="form-label fw-bold">
                                <i class="fas fa-gift text-primary me-1"></i>Asal Perolehan
                            </label>
                            <input type="text" class="form-control @error('asal_perolehan') is-invalid @enderror"
                                id="asal_perolehan" name="asal_perolehan"
                                value="{{ old('asal_perolehan', $koleksiMuseum->asal_perolehan) }}"
                                placeholder="Contoh: Hibah, Pembelian, Temuan...">
                            @error('asal_perolehan') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                    <div class="mb-4">
                        <label for="foto" class="form-label fw-bold">
                            <i class="fas fa-camera text-warning me-1"></i>Foto Koleksi
                        </label>
                        @if($koleksiMuseum->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/' . $koleksiMuseum->foto) }}" alt="Foto {{ $koleksiMuseum->nama_koleksi }}"
                                    class="img-thumbnail" style="max-height:160px;object-fit:cover">
                                <div class="form-text">Foto saat ini. Pilih file baru hanya jika ingin menggantinya.</div>
                            </div>
                        @endif
                        <input type="file" class="form-control @error('foto') is-invalid @enderror"
                            id="foto" name="foto" accept="image/*">
                        <div class="form-text">Format gambar, ukuran maksimal 2 MB.</div>
                        @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-4">
                        <label for="deskripsi" class="form-label fw-bold">
                            <i class="fas fa-align-left text-muted me-1"></i>Deskripsi
                        </label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror"
                            id="deskripsi" name="deskripsi" rows="4">{{ old('deskripsi', $koleksiMuseum->deskripsi) }}</textarea>
                        @error('deskripsi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
                        <a href="{{ route('koleksi-museum.index') }}" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Batal
                        </a>
                        <button type="submit" class="btn btn-warning">
                            <i class="fas fa-save me-1"></i>Perbarui
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
