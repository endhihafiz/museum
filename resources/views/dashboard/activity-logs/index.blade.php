@extends('layouts.app')

@section('title', 'Log Aktivitas - Museum')
@section('breadcrumb', 'Log Aktivitas')

@section('content')
    <div class="row mb-4 align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-2"><i class="fas fa-history text-info me-2"></i>Log Aktivitas</h2>
            <p class="text-muted mb-0">Riwayat perubahan data (buat, ubah, hapus) &mdash; total {{ $totalLog }} aktivitas tercatat</p>
        </div>
    </div>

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
                                        <span class="badge bg-success">Dibuat</span>
                                    @elseif($log->aksi === 'diubah')
                                        <span class="badge bg-warning text-dark">Diubah</span>
                                    @elseif($log->aksi === 'dihapus')
                                        <span class="badge bg-danger">Dihapus</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($log->aksi) }}</span>
                                    @endif
                                </td>
                                <td class="pe-4">{{ $log->deskripsi }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-history text-muted fa-3x mb-3"></i>
                    <p class="text-muted">Belum ada aktivitas tercatat</p>
                </div>
            @endif
        </div>
        @if($logs->hasPages())
            <div class="card-footer bg-white">
                {{ $logs->links() }}
            </div>
        @endif
    </div>
@endsection
