{{--
    Header halaman bersama: ubin ikon + judul + subjudul, plus area aksi di sisi kanan.
    Menggantikan blok header yang sebelumnya disalin-tempel di semua halaman modul.

    Isi komponen (slot default) adalah teks subjudul; tombol-tombol di sisi kanan
    diisi lewat slot bernama "actions".

    Layout "row" (halaman index — grid dua kolom):
        <x-page-header icon="fa-monument" title="Koleksi Museum">
            Kelola data koleksi benda museum
            <x-slot:actions>
                <a href="..." class="btn btn-success">Tambah Koleksi</a>
            </x-slot:actions>
        </x-page-header>
    Lebar kolom dapat diatur lewat prop title-col / actions-col bila perlu.

    Layout "flex" (halaman form & detail — judul kiri, tombol Kembali kanan):
        <x-page-header layout="flex" icon="fa-edit" title="Edit Koleksi Museum">
            Perbarui data koleksi museum
            <x-slot:actions>
                <a href="..." class="btn btn-secondary">Kembali</a>
            </x-slot:actions>
        </x-page-header>
--}}
@props([
    'icon',
    'title',
    'layout' => 'row',
    'titleCol' => 'col-md-6',
    'actionsCol' => 'col-md-6 text-end',
])

@if ($layout === 'flex')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-2 page-title"><i class="fas {{ $icon }} page-title-icon"></i>{{ $title }}</h2>
            <p class="text-muted mb-0">{{ $slot }}</p>
        </div>
        @isset($actions)
            {{ $actions }}
        @endisset
    </div>
@else
    <div class="row mb-4 align-items-center">
        <div class="{{ $titleCol }}">
            <h2 class="fw-bold mb-2 page-title"><i class="fas {{ $icon }} page-title-icon"></i>{{ $title }}</h2>
            <p class="text-muted mb-0">{{ $slot }}</p>
        </div>
        @if (isset($actions) && !$actions->isEmpty())
            <div class="{{ $actionsCol }}">
                {{ $actions }}
            </div>
        @endif
    </div>
@endif
