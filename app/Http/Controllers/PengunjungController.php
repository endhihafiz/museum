<?php

namespace App\Http\Controllers;

use App\Models\Pengunjung;
use Illuminate\Http\Request;

class PengunjungController extends Controller
{
    public function index(Request $request)
    {
        $query = Pengunjung::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $pengunjungs = $query->orderBy('nama')->paginate($perPage)->appends($request->except('page'));

        $totalPengunjung = Pengunjung::count();

        return view('dashboard.pengunjung.index', compact('pengunjungs', 'totalPengunjung'));
    }

    public function create()
    {
        return view('dashboard.pengunjung.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'nullable|email|max:255|unique:pengunjungs,email',
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama.required'  => 'Nama pengunjung wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar.',
        ]);

        try {
            Pengunjung::create($validated);
            return redirect()->route('pengunjung.index')
                ->with('success', 'Data pengunjung berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Pengunjung $pengunjung)
    {
        $pengunjung->load(['peminjamanRuangs.ruang', 'peminjamanKoleksis.koleksiMuseum', 'peminjamanBukus.koleksiBuku']);
        return view('dashboard.pengunjung.show', compact('pengunjung'));
    }

    public function edit(Pengunjung $pengunjung)
    {
        return view('dashboard.pengunjung.edit', compact('pengunjung'));
    }

    public function update(Request $request, Pengunjung $pengunjung)
    {
        $validated = $request->validate([
            'nama'   => 'required|string|max:255',
            'email'  => 'nullable|email|max:255|unique:pengunjungs,email,' . $pengunjung->id,
            'no_hp'  => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ], [
            'nama.required'  => 'Nama pengunjung wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar.',
        ]);

        try {
            $pengunjung->update($validated);
            return redirect()->route('pengunjung.index')
                ->with('success', 'Data pengunjung berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Pengunjung $pengunjung)
    {
        try {
            $pengunjung->delete();
            return redirect()->route('pengunjung.index')
                ->with('success', 'Data pengunjung berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
