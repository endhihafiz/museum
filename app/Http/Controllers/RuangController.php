<?php

namespace App\Http\Controllers;

use App\Models\Ruang;
use App\Support\LogAktivitas;
use Illuminate\Http\Request;

class RuangController extends Controller
{
    public function index(Request $request)
    {
        $query = Ruang::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_ruang', 'like', "%{$search}%")
                  ->orWhere('lokasi', 'like', "%{$search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $ruangs  = $query->orderBy('nama_ruang')->paginate($perPage)->appends($request->except('page'));

        $totalRuang = Ruang::count();

        return view('dashboard.ruang.index', compact('ruangs', 'totalRuang'));
    }

    public function create()
    {
        return view('dashboard.ruang.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'kapasitas'  => 'nullable|integer|min:1',
            'lokasi'     => 'nullable|string|max:255',
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'kapasitas.integer'   => 'Kapasitas harus berupa angka.',
            'kapasitas.min'       => 'Kapasitas minimal 1.',
        ]);

        try {
            $ruangBaru = Ruang::create($validated);
            LogAktivitas::catat('dibuat', $ruangBaru, LogAktivitas::deskripsi('dibuat', 'ruang', $ruangBaru));
            return redirect()->route('ruang.index')
                ->with('success', 'Data ruang berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Ruang $ruang)
    {
        $ruang->load('peminjamanRuangs.peminjam');
        return view('dashboard.ruang.show', compact('ruang'));
    }

    public function edit(Ruang $ruang)
    {
        return view('dashboard.ruang.edit', compact('ruang'));
    }

    public function update(Request $request, Ruang $ruang)
    {
        $validated = $request->validate([
            'nama_ruang' => 'required|string|max:255',
            'kapasitas'  => 'nullable|integer|min:1',
            'lokasi'     => 'nullable|string|max:255',
        ], [
            'nama_ruang.required' => 'Nama ruang wajib diisi.',
            'kapasitas.integer'   => 'Kapasitas harus berupa angka.',
            'kapasitas.min'       => 'Kapasitas minimal 1.',
        ]);

        try {
            $ruang->update($validated);
            LogAktivitas::catat('diubah', $ruang, LogAktivitas::deskripsi('diubah', 'ruang', $ruang));
            return redirect()->route('ruang.index')
                ->with('success', 'Data ruang berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Ruang $ruang)
    {
        try {
            $ruang->delete();
            LogAktivitas::catat('dihapus', $ruang, LogAktivitas::deskripsi('dihapus', 'ruang', $ruang));
            return redirect()->route('ruang.index')
                ->with('success', 'Data ruang berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
