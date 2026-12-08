{{-- Keadaan kosong bersama untuk halaman-halaman index.
     Parameter: $ikon (kelas Font Awesome), $pesan (teks keadaan kosong).
     Slot opsional "aksi": tombol ajakan, mis. tambah data pertama. --}}
<div class="empty-state">
    <div class="empty-state-icon" aria-hidden="true"><i class="{{ $ikon ?? 'fas fa-inbox' }}"></i></div>
    <p class="empty-state-text">{{ $pesan ?? 'Belum ada data' }}</p>
    @if (isset($aksi) && !$aksi->isEmpty())
        {{ $aksi }}
    @endif
</div>
