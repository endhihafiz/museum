@extends('layouts.app')

@section('title', 'Log Aktivitas - Museum')
@section('breadcrumb', 'Log Aktivitas')

@section('content')
    <x-page-header icon="fa-history" title="Log Aktivitas">
        Riwayat perubahan data (buat, ubah, hapus) &mdash; total {{ $totalLog }} aktivitas tercatat
    </x-page-header>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-0">
            @if($logs->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width:5%">No</th>
                                <th style="width:18%">Waktu</th>
                                <th style="width:18%">Pengguna</th>
                                <th style="width:12%">Aksi</th>
                                <th class="pe-4">Deskripsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($logs as $log)
                            <tr>
                                <td class="ps-4">{{ ($logs->currentPage() - 1) * $logs->perPage() + $loop->iteration }}</td>
                                <td>{{ $log->created_at?->format('d M Y H:i') }}</td>
                                <td>{{ $log->user?->name ?? '-' }}</td>
                                <td>
                                    @if($log->aksi === 'dibuat')
                                        <span class="badge badge-tema-positif">Dibuat</span>
                                    @elseif($log->aksi === 'diubah')
                                        <span class="badge badge-tema-peringatan">Diubah</span>
                                    @elseif($log->aksi === 'dihapus')
                                        <span class="badge badge-tema-bahaya">Dihapus</span>
                                    @else
                                        <span class="badge badge-tema-abu">{{ ucfirst($log->aksi) }}</span>
                                    @endif
                                </td>
                                <td class="pe-4">{{ $log->deskripsi }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                @component('partials.empty-state', ['ikon' => 'fas fa-history', 'pesan' => 'Belum ada aktivitas tercatat'])
                @endcomponent
            @endif
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
