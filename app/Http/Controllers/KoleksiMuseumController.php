<?php

namespace App\Http\Controllers;

use App\Models\KoleksiMuseum;
use Illuminate\Http\Request;

class KoleksiMuseumController extends Controller
{
    public function index(Request $request)
    {
        $query = KoleksiMuseum::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_koleksi', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%")
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $perPage = (int) $request->input('per_page', 10);
        $koleksis = $query->orderBy('nama_koleksi')->paginate($perPage)->appends($request->except('page'));

        $totalKoleksi    = KoleksiMuseum::count();
        $dipamerkan      = KoleksiMuseum::where('status', 'dipamerkan')->count();
        $dipinjam        = KoleksiMuseum::where('status', 'dipinjam')->count();
        $disimpan        = KoleksiMuseum::where('status', 'disimpan')->count();

        return view('dashboard.koleksi-museum.index', compact(
            'koleksis', 'totalKoleksi', 'dipamerkan', 'dipinjam', 'disimpan'
        ));
    }

    public function create()
    {
        return view('dashboard.koleksi-museum.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_koleksi' => 'required|string|max:255',
            'kategori'     => 'nullable|string|max:100',
            'tahun'        => 'nullable|integer|min:1|max:' . date('Y'),
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:dipamerkan,dipinjam,disimpan',
        ], [
            'nama_koleksi.required' => 'Nama koleksi wajib diisi.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ]);

        try {
            KoleksiMuseum::create($validated);
            return redirect()->route('koleksi-museum.index')
                ->with('success', 'Data koleksi museum berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(KoleksiMuseum $koleksiMuseum)
    {
        $koleksiMuseum->load('peminjamanKoleksis.pengunjung');
        return view('dashboard.koleksi-museum.show', compact('koleksiMuseum'));
    }

    public function edit(KoleksiMuseum $koleksiMuseum)
    {
        return view('dashboard.koleksi-museum.edit', compact('koleksiMuseum'));
    }

    public function update(Request $request, KoleksiMuseum $koleksiMuseum)
    {
        $validated = $request->validate([
            'nama_koleksi' => 'required|string|max:255',
            'kategori'     => 'nullable|string|max:100',
            'tahun'        => 'nullable|integer|min:1|max:' . date('Y'),
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:dipamerkan,dipinjam,disimpan',
        ], [
            'nama_koleksi.required' => 'Nama koleksi wajib diisi.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
        ]);

        try {
            $koleksiMuseum->update($validated);
            return redirect()->route('koleksi-museum.index')
                ->with('success', 'Data koleksi museum berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(KoleksiMuseum $koleksiMuseum)
    {
        try {
            $koleksiMuseum->delete();
            return redirect()->route('koleksi-museum.index')
                ->with('success', 'Data koleksi museum berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
