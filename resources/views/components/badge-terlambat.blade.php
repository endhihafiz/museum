{{--
    Lencana "Terlambat N hari" untuk baris/detail peminjaman.
    Prop "hari" diisi jumlah hari keterlambatan (mis. $item->hariTerlambat());
    lencana hanya tampil bila nilainya lebih dari 0.

    Varian tampilan:
      default : blok <div> berisi lencana (dipakai di tabel index peminjaman)
      inline  : lencana sebaris dengan class ms-2 (dipakai di halaman detail)
--}}
@props([
    'hari' => 0,
    'inline' => false,
])

@if ($hari > 0)
    @if ($inline)
        <span class="badge badge-tema-bahaya ms-2">Terlambat {{ $hari }} hari</span>
    @else
        <div><span class="badge badge-tema-bahaya">Terlambat {{ $hari }} hari</span></div>
    @endif
@endif
