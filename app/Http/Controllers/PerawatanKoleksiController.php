<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use App\Models\PerawatanKoleksi;
use App\Exports\PerawatanKoleksiExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class PerawatanKoleksiController extends Controller
{
    public function index(Request $request)
    {
        $query = PerawatanKoleksi::with('koleksiMuseum');

        if ($request->filled('koleksi_museum_id')) {
            $query->where('koleksi_museum_id', $request->input('koleksi_museum_id'));
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('jenis_perawatan', 'like', "%{$search}%")
                  ->orWhere('petugas', 'like', "%{$search}%")
                  ->orWhereHas('koleksiMuseum', function ($k) use ($search) {
                      $k->where('nama_koleksi', 'like', "%{$search}%");
                  });
            });
        }

        $perPage = (int) $request->input('per_page', 10);
        $perawatans = $query->orderByDesc('tanggal_perawatan')->orderByDesc('id')
            ->paginate($perPage)->appends($request->except('page'));
        $totalPerawatan = PerawatanKoleksi::count();
        $koleksis = KoleksiMuseum::orderBy('nama_koleksi')->get();

        return view('dashboard.perawatan-koleksi.index', compact('perawatans', 'totalPerawatan', 'koleksis'));
    }

    public function export(Request $request)
    {
        try {
            return Excel::download(
                new PerawatanKoleksiExport(
                    $request->input('koleksi_museum_id'),
                    $request->input('search')
                ),
                'perawatan_koleksi_' . now()->format('Ymd_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function create(Request $request)
    {
        $koleksis = KoleksiMuseum::orderBy('nama_koleksi')->get();
        $koleksiTerpilih = $request->input('koleksi_museum_id');

        return view('dashboard.perawatan-koleksi.create', compact('koleksis', 'koleksiTerpilih'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'koleksi_museum_id' => 'required|exists:koleksi_museums,id',
            'tanggal_perawatan' => 'required|date',
            'jenis_perawatan'   => 'required|string|max:255',
            'petugas'           => 'required|string|max:255',
            'catatan'           => 'nullable|string',
        ], [
            'koleksi_museum_id.required' => 'Koleksi wajib dipilih.',
            'koleksi_museum_id.exists'   => 'Koleksi yang dipilih tidak ditemukan.',
            'tanggal_perawatan.required' => 'Tanggal perawatan wajib diisi.',
            'tanggal_perawatan.date'     => 'Format tanggal perawatan tidak valid.',
            'jenis_perawatan.required'   => 'Jenis perawatan wajib diisi.',
            'petugas.required'           => 'Nama petugas wajib diisi.',
        ]);

        try {
            PerawatanKoleksi::create($validated);
            return redirect()->route('perawatan-koleksi.index')
                ->with('success', 'Data perawatan koleksi berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(PerawatanKoleksi $perawatanKoleksi)
    {
        $perawatanKoleksi->load('koleksiMuseum');
        return view('dashboard.perawatan-koleksi.show', compact('perawatanKoleksi'));
    }

    public function edit(PerawatanKoleksi $perawatanKoleksi)
    {
        $koleksis = KoleksiMuseum::orderBy('nama_koleksi')->get();
        return view('dashboard.perawatan-koleksi.edit', compact('perawatanKoleksi', 'koleksis'));
    }

    public function update(Request $request, PerawatanKoleksi $perawatanKoleksi)
    {
        $validated = $request->validate([
            'koleksi_museum_id' => 'required|exists:koleksi_museums,id',
            'tanggal_perawatan' => 'required|date',
            'jenis_perawatan'   => 'required|string|max:255',
            'petugas'           => 'required|string|max:255',
            'catatan'           => 'nullable|string',
        ], [
            'koleksi_museum_id.required' => 'Koleksi wajib dipilih.',
            'koleksi_museum_id.exists'   => 'Koleksi yang dipilih tidak ditemukan.',
            'tanggal_perawatan.required' => 'Tanggal perawatan wajib diisi.',
            'tanggal_perawatan.date'     => 'Format tanggal perawatan tidak valid.',
            'jenis_perawatan.required'   => 'Jenis perawatan wajib diisi.',
            'petugas.required'           => 'Nama petugas wajib diisi.',
        ]);

        try {
            $perawatanKoleksi->update($validated);
            return redirect()->route('perawatan-koleksi.index')
                ->with('success', 'Data perawatan koleksi berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(PerawatanKoleksi $perawatanKoleksi)
    {
        try {
            $perawatanKoleksi->delete();
            return redirect()->route('perawatan-koleksi.index')
                ->with('success', 'Data perawatan koleksi berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
