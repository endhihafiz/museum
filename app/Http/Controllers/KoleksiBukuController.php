<?php

namespace App\Http\Controllers;

use App\Models\KategoriBuku;
use App\Models\KoleksiBuku;
use App\Support\LogAktivitas;
use App\Exports\KoleksiBukuExport;
use App\Imports\KoleksiBukuImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class KoleksiBukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = KoleksiBuku::with('kategori')->orderBy('created_at', 'desc');

        // Search (by judul, penulis, penerbit, kategori, isbn)
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('penerbit', 'like', "%{$search}%")
                    ->orWhereHas('kategori', function ($qk) use ($search) {
                        $qk->where('nama', 'like', "%{$search}%");
                    })
                    ->orWhere('isbn', 'like', "%{$search}%");
            });
        }

        // Filter by kategori (master data, berdasarkan id)
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->input('kategori_id'));
        }

        // Filter by kondisi
        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->input('kondisi'));
        }

        $perPage = (int) $request->input('per_page', 10);
        $koleksiBuku = $query->paginate($perPage)->appends($request->except('page'));

        // Statistics for cards
        $totalBuku = KoleksiBuku::count();
        $totalStok = KoleksiBuku::sum('stok');
        $kondisiBaik = KoleksiBuku::where('kondisi', 'Baik')->count();
        $kondisiRusak = KoleksiBuku::where('kondisi', 'Rusak')->count();

        // Daftar kategori (master data) untuk filter
        $kategoriBuku = KategoriBuku::orderBy('nama')->get();

        return view('dashboard.koleksi-buku.index', compact(
            'koleksiBuku',
            'totalBuku',
            'totalStok',
            'kondisiBaik',
            'kondisiRusak',
            'kategoriBuku'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = KategoriBuku::orderBy('nama')->get();
        return view('dashboard.koleksi-buku.create', compact('kategoris'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'nullable|string|max:20',
            'kategori_id' => 'required|exists:kategori_bukus,id',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup,Rusak',
        ]);

        try {
            $buku = KoleksiBuku::create($validated);
            LogAktivitas::catat('dibuat', $buku, LogAktivitas::deskripsi('dibuat', 'koleksi buku', $buku));

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(KoleksiBuku $koleksiBuku)
    {
        $koleksiBuku->load('kategori');
        return view('dashboard.koleksi-buku.show', compact('koleksiBuku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(KoleksiBuku $koleksiBuku)
    {
        $kategoris = KategoriBuku::orderBy('nama')->get();
        return view('dashboard.koleksi-buku.edit', compact('koleksiBuku', 'kategoris'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, KoleksiBuku $koleksiBuku)
    {
        $validated = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:100',
            'penerbit' => 'required|string|max:100',
            'tahun_terbit' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'isbn' => 'nullable|string|max:20',
            'kategori_id' => 'required|exists:kategori_bukus,id',
            'jumlah_halaman' => 'nullable|integer|min:1',
            'deskripsi' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'kondisi' => 'required|in:Baik,Cukup,Rusak',
        ]);

        try {
            $koleksiBuku->update($validated);
            LogAktivitas::catat('diubah', $koleksiBuku, LogAktivitas::deskripsi('diubah', 'koleksi buku', $koleksiBuku));

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(KoleksiBuku $koleksiBuku)
    {
        try {
            $koleksiBuku->delete();
            LogAktivitas::catat('dihapus', $koleksiBuku, LogAktivitas::deskripsi('dihapus', 'koleksi buku', $koleksiBuku));

            return redirect()->route('koleksi-buku.index')
                ->with('success', 'Data buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * Export koleksi buku to Excel
     */
    public function export(Request $request)
    {
        try {
            $fileName = 'koleksi_buku_' . now()->format('Ymd_His') . '.xlsx';

            return Excel::download(
                new KoleksiBukuExport(
                    $request->input('start_date'),
                    $request->input('end_date'),
                    $request->input('kategori_id', $request->input('kategori')),
                    $request->input('kondisi')
                ),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal mengexport data: ' . $e->getMessage());
        }
    }

    /**
     * Download template for import
     */
    public function downloadTemplate()
    {
        try {
            $fileName = 'template_koleksi_buku.xlsx';

            return Excel::download(
                new KoleksiBukuExport(null, null, null, null, true),
                $fileName
            );
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }



    /**
     * Import koleksi buku from Excel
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
            
            // Simpan file sementara ke dalam folder storage agar tidak error
            $filename = rand() . '_' . $file->getClientOriginalName();
            $file->storeAs('temp', $filename, 'local');
            $path = storage_path('app/temp/' . $filename);

            $import = new KoleksiBukuImport();

            // Gunakan Excel::import agar WithValidation + SkipsFailures pada
            // kelas import benar-benar berjalan (pola yang sama seperti modul
            // lain). Excel::toArray + memanggil model() manual melewati
            // validasi dan membuang laporan kegagalan baris.
            Excel::import($import, $path);

            // Hapus file sementara setelah selesai
            if (file_exists($path)) {
                unlink($path);
            }

            $successCount = $import->rowCount;
            $failures     = $import->failures();
            $failCount    = $failures->count();

            $errors = [];
            foreach ($failures->take(10) as $failure) {
                $errors[] = 'Baris ' . $failure->row() . ': ' . implode('; ', $failure->errors());
            }

            $message = "Import selesai: {$successCount} buku ditambahkan/diperbarui";
            if ($failCount > 0) {
                $message .= ", {$failCount} baris gagal validasi dan dilewati";
            }

            return redirect()->route('koleksi-buku.index')
                ->with($successCount > 0 ? 'success' : 'warning', $message)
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
