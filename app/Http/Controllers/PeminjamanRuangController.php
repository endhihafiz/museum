<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuang;
use App\Models\Peminjam;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanRuangExport;

class PeminjamanRuangController extends Controller
{
    /**
     * Menampilkan daftar data peminjaman ruang.
     */
    public function index(Request $request)
    {
        $sort  = $request->input('sort', 'desc');
        $query = PeminjamanRuang::with(['peminjam', 'ruang'])->orderBy('tanggal_pinjam', $sort);

        $start = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $end   = $request->input('tanggal_selesai') ?? $request->input('end_date');

        if ($start) $query->whereDate('tanggal_pinjam', '>=', $start);
        if ($end)   $query->whereDate('tanggal_pinjam', '<=', $end);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjam', fn($q2) => $q2->where('nama', 'like', "%{$search}%"))
                  ->orWhere('nama_peminjam', 'like', "%{$search}%")
                  ->orWhere('dasar_peminjaman', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $perPage    = (int) $request->input('per_page', 10);
        $peminjaman = $query->paginate($perPage)->appends($request->except('page'));

        $totalPeminjaman = PeminjamanRuang::count();
        $bulanIniCount   = PeminjamanRuang::whereMonth('tanggal_pinjam', Carbon::now()->month)
                            ->whereYear('tanggal_pinjam', Carbon::now()->year)->count();
        $mingguIniCount  = PeminjamanRuang::whereBetween('tanggal_pinjam', [
                            Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $hariIniCount    = PeminjamanRuang::whereDate('tanggal_pinjam', Carbon::today())->count();

        return view('dashboard.peminjaman-ruang.index', compact(
            'peminjaman', 'totalPeminjaman', 'bulanIniCount', 'mingguIniCount', 'hariIniCount'
        ));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        $peminjams = Peminjam::orderBy('nama')->get();
        $ruangs      = Ruang::orderBy('nama_ruang')->get();
        return view('dashboard.peminjaman-ruang.create', compact('peminjams', 'ruangs'));
    }

    /**
     * Menyimpan data peminjaman baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'ruang_id'        => 'required|exists:ruangs,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'dasar_peminjaman'=> 'required|string',
            'keterangan'      => 'nullable|string',
            'status'          => 'nullable|string',
        ], [
            'peminjam_id.required'    => 'Peminjam wajib dipilih.',
            'ruang_id.required'         => 'Ruang wajib dipilih.',
            'tanggal_pinjam.required'   => 'Tanggal pinjam wajib diisi.',
            'dasar_peminjaman.required' => 'Dasar peminjaman wajib diisi.',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = 'dipinjam';
        }

        // F3: tanggal kembali aktual otomatis mengikuti status
        $validated['tanggal_kembali_aktual'] = $validated['status'] === 'dikembalikan'
            ? Carbon::today()
            : null;

        try {
            PeminjamanRuang::create($validated);
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail data tertentu.
     */
    public function show(PeminjamanRuang $peminjamanRuang)
    {
        $peminjamanRuang->load(['peminjam', 'ruang']);
        return view('dashboard.peminjaman-ruang.show', compact('peminjamanRuang'));
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(PeminjamanRuang $peminjamanRuang)
    {
        $peminjams = Peminjam::orderBy('nama')->get();
        $ruangs      = Ruang::orderBy('nama_ruang')->get();
        return view('dashboard.peminjaman-ruang.edit', compact('peminjamanRuang', 'peminjams', 'ruangs'));
    }

    /**
     * Memperbarui data di database.
     */
    public function update(Request $request, PeminjamanRuang $peminjamanRuang)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'ruang_id'        => 'required|exists:ruangs,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'dasar_peminjaman'=> 'required|string',
            'keterangan'      => 'nullable|string',
            'status'          => 'nullable|string',
        ], [
            'peminjam_id.required'    => 'Peminjam wajib dipilih.',
            'ruang_id.required'         => 'Ruang wajib dipilih.',
            'tanggal_pinjam.required'   => 'Tanggal pinjam wajib diisi.',
            'dasar_peminjaman.required' => 'Dasar peminjaman wajib diisi.',
        ]);

        // F3: isi aktual saat berubah menjadi 'dikembalikan' (bila belum terisi),
        // kosongkan saat kembali menjadi 'dipinjam'
        $statusBaru = $validated['status'] ?? $peminjamanRuang->status;
        if ($statusBaru === 'dikembalikan') {
            $validated['tanggal_kembali_aktual'] = $peminjamanRuang->tanggal_kembali_aktual ?? Carbon::today();
        } elseif ($statusBaru === 'dipinjam') {
            $validated['tanggal_kembali_aktual'] = null;
        }

        try {
            $peminjamanRuang->update($validated);
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(PeminjamanRuang $peminjamanRuang)
    {
        try {
            $peminjamanRuang->delete();
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    /**
     * Export ke Excel.
     */
    public function export(Request $request)
    {
        $from     = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $to       = $request->input('tanggal_selesai') ?? $request->input('end_date');
        $fileName = 'peminjaman_ruang_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new PeminjamanRuangExport($from, $to), $fileName);
    }

    /**
     * Import dari Excel/CSV.
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xls,xlsx,csv']);

        try {
            $file     = $request->file('file');
            $filename = rand() . '_' . $file->getClientOriginalName();
            $file->storeAs('temp', $filename, 'local');
            $path = storage_path('app/temp/' . $filename);

            $import = new \App\Imports\PeminjamanRuangImport();
            Excel::import($import, $path);

            if (file_exists($path)) unlink($path);

            if ($import->rowCount > 0) {
                return redirect()->back()->with('success', 'Berhasil mengimport ' . $import->rowCount . ' data!');
            } else {
                return redirect()->back()->with('warning', 'Tidak ada data yang diimport. Periksa format file.');
            }
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Download template.
     */
    public function downloadTemplate()
    {
        $path = public_path('templates/Template_Peminjaman_Ruang.xlsx');
        return response()->download($path);
    }
}
