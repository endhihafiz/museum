<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanBuku;
use App\Models\Pengunjung;
use App\Models\KoleksiBuku;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanBukuController extends Controller
{
    public function index(Request $request)
    {
        $query = PeminjamanBuku::with(['pengunjung', 'koleksiBuku']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('pengunjung', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            })->orWhereHas('koleksiBuku', function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        $perPage      = (int) $request->input('per_page', 10);
        $peminjamans  = $query->orderBy('tanggal_pinjam', 'desc')->paginate($perPage)->appends($request->except('page'));

        $totalPeminjaman = PeminjamanBuku::count();
        $sedangDipinjam  = PeminjamanBuku::where('status', 'dipinjam')->count();
        $sudahKembali    = PeminjamanBuku::where('status', 'dikembalikan')->count();
        $bulanIni        = PeminjamanBuku::whereMonth('tanggal_pinjam', Carbon::now()->month)
                            ->whereYear('tanggal_pinjam', Carbon::now()->year)->count();

        return view('dashboard.peminjaman-buku.index', compact(
            'peminjamans', 'totalPeminjaman', 'sedangDipinjam', 'sudahKembali', 'bulanIni'
        ));
    }

    public function create()
    {
        $pengunjungs  = Pengunjung::orderBy('nama')->get();
        $koleksiBukus = KoleksiBuku::orderBy('judul')->get();
        return view('dashboard.peminjaman-buku.create', compact('pengunjungs', 'koleksiBukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pengunjung_id'   => 'required|exists:pengunjungs,id',
            'koleksi_buku_id' => 'required|exists:koleksi_buku,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan',
        ], [
            'pengunjung_id.required'   => 'Pengunjung wajib dipilih.',
            'pengunjung_id.exists'     => 'Pengunjung tidak ditemukan.',
            'koleksi_buku_id.required' => 'Buku wajib dipilih.',
            'koleksi_buku_id.exists'   => 'Buku tidak ditemukan.',
            'tanggal_pinjam.required'  => 'Tanggal pinjam wajib diisi.',
            'status.required'          => 'Status wajib dipilih.',
        ]);

        try {
            PeminjamanBuku::create($validated);
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil ditambahkan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(PeminjamanBuku $peminjamanBuku)
    {
        $peminjamanBuku->load(['pengunjung', 'koleksiBuku']);
        return view('dashboard.peminjaman-buku.show', compact('peminjamanBuku'));
    }

    public function edit(PeminjamanBuku $peminjamanBuku)
    {
        $pengunjungs  = Pengunjung::orderBy('nama')->get();
        $koleksiBukus = KoleksiBuku::orderBy('judul')->get();
        return view('dashboard.peminjaman-buku.edit', compact('peminjamanBuku', 'pengunjungs', 'koleksiBukus'));
    }

    public function update(Request $request, PeminjamanBuku $peminjamanBuku)
    {
        $validated = $request->validate([
            'pengunjung_id'   => 'required|exists:pengunjungs,id',
            'koleksi_buku_id' => 'required|exists:koleksi_buku,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan',
        ], [
            'pengunjung_id.required'   => 'Pengunjung wajib dipilih.',
            'koleksi_buku_id.required' => 'Buku wajib dipilih.',
            'tanggal_pinjam.required'  => 'Tanggal pinjam wajib diisi.',
            'status.required'          => 'Status wajib dipilih.',
        ]);

        try {
            $peminjamanBuku->update($validated);
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(PeminjamanBuku $peminjamanBuku)
    {
        try {
            $peminjamanBuku->delete();
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
