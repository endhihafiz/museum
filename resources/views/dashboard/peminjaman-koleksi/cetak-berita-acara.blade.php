@extends('layouts.print')

@section('title', 'Berita Acara Peminjaman Koleksi — Museum Kartini Jepara')
@section('judul-dokumen', 'Berita Acara Peminjaman Koleksi')

@section('content')
    <p class="nomor-dokumen">Nomor: BA/PK/{{ $peminjamanKoleksi->id }}/{{ $peminjamanKoleksi->tanggal_peminjaman?->format('Y') ?? now()->format('Y') }}</p>

    <p>Pada hari ini, {{ now()->locale('id')->translatedFormat('l, j F Y') }}, telah dilakukan serah terima peminjaman koleksi Museum Kartini Jepara dengan data sebagai berikut:</p>

    <table class="data">
        <tr>
            <th>Nama Koleksi</th>
            <td>: {{ $peminjamanKoleksi->koleksiMuseum?->nama_koleksi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nomor Registrasi</th>
            <td>: {{ $peminjamanKoleksi->koleksiMuseum?->nomor_registrasi ?? $peminjamanKoleksi->nomor_regis ?? '-' }}</td>
        </tr>
        <tr>
            <th>Kondisi Koleksi</th>
            <td>: {{ $peminjamanKoleksi->koleksiMuseum?->kondisi ?? '-' }}</td>
        </tr>
        <tr>
            <th>Nama Peminjam</th>
            <td>: {{ $peminjamanKoleksi->peminjam?->nama ?? '-' }}</td>
        </tr>
        @if($peminjamanKoleksi->peminjam?->instansi)
        <tr>
            <th>Instansi Peminjam</th>
            <td>: {{ $peminjamanKoleksi->peminjam->instansi }}</td>
        </tr>
        @endif
        <tr>
            <th>Tanggal Pinjam</th>
            <td>: {{ $peminjamanKoleksi->tanggal_peminjaman?->locale('id')->translatedFormat('j F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Kembali (Jatuh Tempo)</th>
            <td>: {{ $peminjamanKoleksi->tanggal_kembali?->locale('id')->translatedFormat('j F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>: {{ ucfirst($peminjamanKoleksi->status ?? '-') }}</td>
        </tr>
    </table>

    <p>Dengan ini peminjam menyatakan telah menerima koleksi tersebut di atas dalam kondisi sebagaimana tercatat, dan bertanggung jawab untuk menjaga serta mengembalikannya kepada Museum Kartini Jepara paling lambat pada tanggal jatuh tempo yang tertera.</p>

    <p>Demikian berita acara ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

    <table class="ttd">
        <tr>
            <td>
                Petugas Museum
                <div class="ruang-ttd"></div>
                <div class="nama-ttd">{{ auth()->user()?->name ?? '-' }}</div>
                <div>Petugas Museum</div>
            </td>
            <td>
                Peminjam
                <div class="ruang-ttd"></div>
                <div class="nama-ttd">{{ $peminjamanKoleksi->peminjam?->nama ?? '-' }}</div>
                <div>Peminjam</div>
            </td>
        </tr>
    </table>
@endsection
