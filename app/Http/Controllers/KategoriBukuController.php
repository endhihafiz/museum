<?php

namespace App\Http\Controllers;

use App\Models\KategoriBuku;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KategoriBukuController extends Controller
{
    public function index(Request $request)
    {
        $query = KategoriBuku::withCount('koleksiBukus');

        if ($request->filled('search')) {
            $query->where('nama', 'like', "%{$request->search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $kategoris = $query->orderBy('nama')->paginate($perPage)->appends($request->except('page'));
        $totalKategori = KategoriBuku::count();

        return view('dashboard.kategori-buku.index', compact('kategoris', 'totalKategori'));
    }

    public function create()
    {
        return view('dashboard.kategori-buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255|unique:kategori_bukus,nama',
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        try {
            KategoriBuku::create($validated);
            return redirect()->route('kategori-buku.index')
                ->with('success', 'Kategori buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(KategoriBuku $kategoriBuku)
    {
        return redirect()->route('kategori-buku.edit', $kategoriBuku);
    }

    public function edit(KategoriBuku $kategoriBuku)
    {
        return view('dashboard.kategori-buku.edit', compact('kategoriBuku'));
    }

    public function update(Request $request, KategoriBuku $kategoriBuku)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255', Rule::unique('kategori_bukus', 'nama')->ignore($kategoriBuku->id)],
        ], [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.unique' => 'Nama kategori sudah ada.',
        ]);

        try {
            $kategoriBuku->update($validated);
            return redirect()->route('kategori-buku.index')
                ->with('success', 'Kategori buku berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(KategoriBuku $kategoriBuku)
    {
        if ($kategoriBuku->koleksiBukus()->exists()) {
            return redirect()->back()
                ->with('error', 'Kategori tidak dapat dihapus karena masih dipakai oleh data koleksi buku.');
        }

        try {
            $kategoriBuku->delete();
            return redirect()->route('kategori-buku.index')
                ->with('success', 'Kategori buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
