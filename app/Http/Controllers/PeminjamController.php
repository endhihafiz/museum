<?php

namespace App\Http\Controllers;

use App\Models\Peminjam;
use App\Support\LogAktivitas;
use App\Exports\PeminjamExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;

class PeminjamController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjam::query();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_hp', 'like', "%{$search}%")
                  ->orWhere('alamat', 'like', "%{$search}%");
        }

        $perPage = (int) $request->input('per_page', 10);
        $peminjams = $query->orderBy('nama')->paginate($perPage)->appends($request->except('page'));

        $totalPeminjam = Peminjam::count();

        return view('dashboard.peminjam.index', compact('peminjams', 'totalPeminjam'));
    }

    public function export(Request $request)
    {
        try {
            return Excel::download(
                new PeminjamExport($request->input('search')),
                'peminjam_' . now()->format('Ymd_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function create()
    {
        return view('dashboard.peminjam.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'nullable|email|max:255|unique:peminjams,email',
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:500',
            'instansi' => 'nullable|string|max:255',
        ], [
            'nama.required'  => 'Nama peminjam wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar.',
        ]);

        try {
            $peminjamBaru = Peminjam::create($validated);
            LogAktivitas::catat('dibuat', $peminjamBaru, LogAktivitas::deskripsi('dibuat', 'peminjam', $peminjamBaru));
            return redirect()->route('peminjam.index')
                ->with('success', 'Data peminjam berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(Peminjam $peminjam)
    {
        $peminjam->load(['peminjamanRuangs.ruang', 'peminjamanKoleksis.koleksiMuseum', 'peminjamanBukus.koleksiBuku']);
        return view('dashboard.peminjam.show', compact('peminjam'));
    }

    public function edit(Peminjam $peminjam)
    {
        return view('dashboard.peminjam.edit', compact('peminjam'));
    }

    public function update(Request $request, Peminjam $peminjam)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:255',
            'email'    => 'nullable|email|max:255|unique:peminjams,email,' . $peminjam->id,
            'no_hp'    => 'nullable|string|max:20',
            'alamat'   => 'nullable|string|max:500',
            'instansi' => 'nullable|string|max:255',
        ], [
            'nama.required'  => 'Nama peminjam wajib diisi.',
            'email.email'    => 'Format email tidak valid.',
            'email.unique'   => 'Email sudah terdaftar.',
        ]);

        try {
            $peminjam->update($validated);
            LogAktivitas::catat('diubah', $peminjam, LogAktivitas::deskripsi('diubah', 'peminjam', $peminjam));
            return redirect()->route('peminjam.index')
                ->with('success', 'Data peminjam berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(Peminjam $peminjam)
    {
        try {
            $peminjam->delete();
            LogAktivitas::catat('dihapus', $peminjam, LogAktivitas::deskripsi('dihapus', 'peminjam', $peminjam));
            return redirect()->route('peminjam.index')
                ->with('success', 'Data peminjam berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
