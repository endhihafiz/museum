<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * F8: Halaman Log Aktivitas (khusus admin): daftar aktivitas
     * buat/ubah/hapus terbaru dari seluruh modul yang dicatat.
     */
    public function index(Request $request)
    {
        $perPage = (int) $request->input('per_page', 10);
        $logs = ActivityLog::with('user')
            ->latest()
            ->paginate($perPage)
            ->appends($request->except('page'));

        $totalLog = ActivityLog::count();

        return view('dashboard.activity-logs.index', compact('logs', 'totalLog'));
    }
}
