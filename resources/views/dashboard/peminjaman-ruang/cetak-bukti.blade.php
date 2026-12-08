@extends('layouts.print')

@section('title', 'Bukti Peminjaman Ruang — Museum Kartini Jepara')
@section('judul-dokumen', 'Bukti Peminjaman Ruang')

@section('content')
    <p class="nomor-dokumen">Nomor: BP/PR/{{ $peminjamanRuang->id }}/{{ $peminjamanRuang->tanggal_pinjam?->format('Y') ?? now()->format('Y') }}</p>

    <p>Bukti peminjaman ruang Museum Kartini Jepara dengan data sebagai berikut:</p>

    <table class="data">
        <tr>
            <th>Nama Ruang</th>
            <td>: {{ $peminjamanRuang->ruang?->nama_ruang ?? '-' }}</td>
        </tr>
        @if($peminjamanRuang->ruang?->lokasi)
        <tr>
            <th>Lokasi Ruang</th>
            <td>: {{ $peminjamanRuang->ruang->lokasi }}</td>
        </tr>
        @endif
        <tr>
            <th>Nama Peminjam</th>
            <td>: {{ $peminjamanRuang->peminjam?->nama ?? $peminjamanRuang->nama_peminjam ?? '-' }}</td>
        </tr>
        @if($peminjamanRuang->peminjam?->instansi)
        <tr>
            <th>Instansi Peminjam</th>
            <td>: {{ $peminjamanRuang->peminjam->instansi }}</td>
        </tr>
        @endif
        <tr>
            <th>Tanggal Pinjam</th>
            <td>: {{ $peminjamanRuang->tanggal_pinjam?->locale('id')->translatedFormat('j F Y') ?? '-' }}</td>
        </tr>
        <tr>
            <th>Tanggal Kembali (Jatuh Tempo)</th>
            <td>: {{ $peminjamanRuang->tanggal_kembali?->locale('id')->translatedFormat('j F Y') ?? '-' }}</td>
        </tr>
        @if($peminjamanRuang->dasar_peminjaman)
        <tr>
            <th>Dasar Peminjaman</th>
            <td>: {{ $peminjamanRuang->dasar_peminjaman }}</td>
        </tr>
        @endif
        @if($peminjamanRuang->keterangan)
        <tr>
            <th>Keterangan</th>
            <td>: {{ $peminjamanRuang->keterangan }}</td>
        </tr>
        @endif
        <tr>
            <th>Status</th>
            <td>: {{ ucfirst($peminjamanRuang->status ?? '-') }}</td>
        </tr>
    </table>

    <p>Dengan ini peminjam menyatakan telah menerima hak pemakaian ruang tersebut di atas sesuai jadwal yang tercatat, dan bertanggung jawab menjaga ketertiban serta kebersihan ruang selama masa peminjaman.</p>

    <p>Demikian bukti peminjaman ini dibuat untuk dipergunakan sebagaimana mestinya.</p>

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
                <div class="nama-ttd">{{ $peminjamanRuang->peminjam?->nama ?? $peminjamanRuang->nama_peminjam ?? '-' }}</div>
                <div>Peminjam</div>
            </td>
        </tr>
    </table>
@endsection
