<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanKoleksi;
use Illuminate\Http\Request;
use App\Exports\PeminjamanKoleksiExport;
use App\Imports\PeminjamanKoleksiImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\ValidationException;

class PeminjamanKoleksiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = PeminjamanKoleksi::query();

        // Optional filtering by search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('peminjam', 'like', "%{$search}%")
                  ->orWhere('nama_koleksi', 'like', "%{$search}%")
                  ->orWhere('nomor_regis', 'like', "%{$search}%");
        }

        // Filtering by start_date
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_peminjaman', '>=', $request->start_date);
        }

        // Filtering by end_date
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_peminjaman', '<=', $request->end_date);
        }

        $peminjamans = $query->orderBy('tanggal_peminjaman', 'desc')->paginate(10)->withQueryString();

        return view('dashboard.peminjaman-koleksi.index', compact('peminjamans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.peminjaman-koleksi.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam' => 'required|string|max:255',
            'nama_koleksi' => 'required|string|max:255',
            'nomor_regis' => 'required|string|max:100',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date|after_or_equal:tanggal_peminjaman',
        ]);

        PeminjamanKoleksi::create($validated);

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PeminjamanKoleksi $peminjamanKoleksi)
    {
        return view('dashboard.peminjaman-koleksi.show', compact('peminjamanKoleksi'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PeminjamanKoleksi $peminjamanKoleksi)
    {
        return view('dashboard.peminjaman-koleksi.edit', compact('peminjamanKoleksi'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeminjamanKoleksi $peminjamanKoleksi)
    {
        $validated = $request->validate([
            'peminjam' => 'required|string|max:255',
            'nama_koleksi' => 'required|string|max:255',
            'nomor_regis' => 'required|string|max:100',
            'tanggal_peminjaman' => 'required|date',
            'tanggal_pengembalian' => 'nullable|date|after_or_equal:tanggal_peminjaman',
        ]);

        $peminjamanKoleksi->update($validated);

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeminjamanKoleksi $peminjamanKoleksi)
    {
        $peminjamanKoleksi->delete();

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil dihapus.');
    }

    /**
     * Download template for import
     */
    public function downloadTemplate()
    {
        try {
            $fileName = 'template_peminjaman_koleksi.xlsx';

            return Excel::download(
                new PeminjamanKoleksiExport(null, null, true),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }

    /**
     * Export peminjaman koleksi to Excel
     */
    public function export(Request $request)
    {
        try {
            $fileName = 'peminjaman_koleksi_' . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(
                new PeminjamanKoleksiExport(
                    $request->input('start_date'),
                    $request->input('end_date')
                ),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengexport data: ' . $e->getMessage());
        }
    }

    /**
     * Import peminjaman koleksi from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes' => 'File harus berformat .xlsx, .xls, atau .csv',
            'file.max' => 'Ukuran file maksimal 5MB',
        ]);

        try {
            $file = $request->file('file');
            $import = new PeminjamanKoleksiImport();
            $data = Excel::toArray($import, $file);

            $successCount = 0;
            $failCount = 0;
            $errors = [];

            foreach ($data[0] as $rowIndex => $row) {
                if (empty($row['peminjam'] ?? null) || empty($row['nama_koleksi'] ?? null)) {
                    $failCount++;
                    continue;
                }

                try {
                    $import->model($row);
                    $successCount++;
                } catch (\Exception $e) {
                    $failCount++;
                    $errors[] = "Baris " . ($rowIndex + 2) . ": " . $e->getMessage();
                }
            }

            $message = "Import berhasil: {$successCount} data peminjaman ditambahkan/diperbarui";
            if ($failCount > 0) {
                $message .= ", {$failCount} baris gagal";
            }

            return redirect()->route('peminjaman-koleksi.index')
                ->with('success', $message)
                ->with('errors', $errors);
        } catch (ValidationException $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Validasi data gagal: ' . json_encode($e->errors()));
        } catch (\Exception $e) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal mengimport data: ' . $e->getMessage());
        }
    }
}
