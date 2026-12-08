<?php

namespace App\Http\Controllers;

use App\Models\KategoriKoleksi;
use App\Models\KoleksiMuseum;
use App\Support\LogAktivitas;
use App\Exports\KoleksiMuseumExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KoleksiMuseumController extends Controller
{
    public function index(Request $request)
    {
        $query = KoleksiMuseum::with('kategori');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('nama_koleksi', 'like', "%{$search}%")
                  ->orWhereHas('kategori', function ($q) use ($search) {
                      $q->where('nama', 'like', "%{$search}%");
                  })
                  ->orWhere('deskripsi', 'like', "%{$search}%");
        }

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->input('kategori_id'));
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

        $kategoriKoleksis = KategoriKoleksi::orderBy('nama')->get();

        return view('dashboard.koleksi-museum.index', compact(
            'koleksis', 'totalKoleksi', 'dipamerkan', 'dipinjam', 'disimpan', 'kategoriKoleksis'
        ));
    }

    public function export(Request $request)
    {
        try {
            return Excel::download(
                new KoleksiMuseumExport(
                    $request->input('search'),
                    $request->input('kategori_id'),
                    $request->input('status')
                ),
                'koleksi_museum_' . now()->format('Ymd_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $kategoris = KategoriKoleksi::orderBy('nama')->get();
        return view('dashboard.koleksi-museum.create', compact('kategoris'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_koleksi' => 'required|string|max:255',
            'kategori_id'  => 'nullable|exists:kategori_koleksis,id',
            'tahun'        => 'nullable|integer|min:1|max:' . date('Y'),
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:dipamerkan,dipinjam,disimpan',
            'nomor_registrasi' => 'nullable|string|max:255|unique:koleksi_museums,nomor_registrasi',
            'foto'             => 'nullable|image|max:2048',
            'kondisi'          => 'nullable|string|max:255',
            'lokasi_simpan'    => 'nullable|string|max:255',
            'asal_perolehan'   => 'nullable|string|max:255',
        ], [
            'nama_koleksi.required' => 'Nama koleksi wajib diisi.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
            'nomor_registrasi.unique' => 'Nomor registrasi sudah digunakan oleh koleksi lain.',
            'foto.image'            => 'Foto harus berupa file gambar.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Upload foto ke disk public (folder koleksi); simpan path-nya saja
        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('koleksi', 'public');
        } else {
            unset($validated['foto']);
        }

        try {
            $koleksi = KoleksiMuseum::create($validated);
            LogAktivitas::catat('dibuat', $koleksi, LogAktivitas::deskripsi('dibuat', 'koleksi museum', $koleksi));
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
        $koleksiMuseum->load(['kategori', 'peminjamanKoleksis.peminjam', 'perawatanKoleksis' => function ($q) {
            $q->orderByDesc('tanggal_perawatan')->orderByDesc('id');
        }]);
        return view('dashboard.koleksi-museum.show', compact('koleksiMuseum'));
    }

    public function edit(KoleksiMuseum $koleksiMuseum)
    {
        $kategoris = KategoriKoleksi::orderBy('nama')->get();
        return view('dashboard.koleksi-museum.edit', compact('koleksiMuseum', 'kategoris'));
    }

    public function update(Request $request, KoleksiMuseum $koleksiMuseum)
    {
        $validated = $request->validate([
            'nama_koleksi' => 'required|string|max:255',
            'kategori_id'  => 'nullable|exists:kategori_koleksis,id',
            'tahun'        => 'nullable|integer|min:1|max:' . date('Y'),
            'deskripsi'    => 'nullable|string',
            'status'       => 'required|in:dipamerkan,dipinjam,disimpan',
            'nomor_registrasi' => ['nullable', 'string', 'max:255', Rule::unique('koleksi_museums', 'nomor_registrasi')->ignore($koleksiMuseum->id)],
            'foto'             => 'nullable|image|max:2048',
            'kondisi'          => 'nullable|string|max:255',
            'lokasi_simpan'    => 'nullable|string|max:255',
            'asal_perolehan'   => 'nullable|string|max:255',
        ], [
            'nama_koleksi.required' => 'Nama koleksi wajib diisi.',
            'status.required'       => 'Status wajib dipilih.',
            'status.in'             => 'Status tidak valid.',
            'nomor_registrasi.unique' => 'Nomor registrasi sudah digunakan oleh koleksi lain.',
            'foto.image'            => 'Foto harus berupa file gambar.',
            'foto.max'              => 'Ukuran foto maksimal 2 MB.',
        ]);

        // Foto baru menggantikan foto lama: hapus file lama dari disk public
        if ($request->hasFile('foto')) {
            if ($koleksiMuseum->foto) {
                Storage::disk('public')->delete($koleksiMuseum->foto);
            }
            $validated['foto'] = $request->file('foto')->store('koleksi', 'public');
        } else {
            unset($validated['foto']);
        }

        try {
            $koleksiMuseum->update($validated);
            LogAktivitas::catat('diubah', $koleksiMuseum, LogAktivitas::deskripsi('diubah', 'koleksi museum', $koleksiMuseum));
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
            if ($koleksiMuseum->foto) {
                Storage::disk('public')->delete($koleksiMuseum->foto);
            }
            $koleksiMuseum->delete();
            LogAktivitas::catat('dihapus', $koleksiMuseum, LogAktivitas::deskripsi('dihapus', 'koleksi museum', $koleksiMuseum));
            return redirect()->route('koleksi-museum.index')
                ->with('success', 'Data koleksi museum berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
