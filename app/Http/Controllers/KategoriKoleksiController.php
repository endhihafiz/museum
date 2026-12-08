<?php

namespace App\Http\Controllers;

use App\Models\KategoriKoleksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriKoleksiController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriKoleksi::withCount('koleksiMuseums');

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $kategoris = $query->orderBy('nama')->paginate($perPage)->appends($request->except('page'));
        $totalKategori = KategoriKoleksi::count();

        return view('dashboard.kategori-koleksi.index', compact('kategoris', 'totalKategori'));
    }

    public function create()
    {
        return view('dashboard.kategori-koleksi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_koleksis,nama',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        try {
            KategoriKoleksi::create($validated);
            return redirect()->route('kategori-koleksi.index')
                ->with('success', 'Kategori koleksi museum berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(KategoriKoleksi $kategoriKoleksi)
    {
        return redirect()->route('kategori-koleksi.edit', $kategoriKoleksi);
    }

    public function edit(KategoriKoleksi $kategoriKoleksi)
    {
        return view('dashboard.kategori-koleksi.edit', compact('kategoriKoleksi'));
    }

    public function update(Request $request, KategoriKoleksi $kategoriKoleksi)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kategori_koleksis', 'nama')->ignore($kategoriKoleksi->id)],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        try {
            $kategoriKoleksi->update($validated);
            return redirect()->route('kategori-koleksi.index')
                ->with('success', 'Kategori koleksi museum berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(KategoriKoleksi $kategoriKoleksi)
    {
        if ($kategoriKoleksi->koleksiMuseums()->exists()) {
            return redirect()->back()
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data koleksi museum.');
        }

        try {
            $kategoriKoleksi->delete();
            return redirect()->route('kategori-koleksi.index')
                ->with('success', 'Kategori koleksi museum berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
