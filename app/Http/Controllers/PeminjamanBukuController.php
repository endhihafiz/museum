<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanBuku;
use App\Support\LogAktivitas;
use App\Models\Peminjam;
use App\Models\KoleksiBuku;
use App\Exports\PeminjamanBukuExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PeminjamanBukuController extends Controller
{
    /**
     * F4: Kurangi stok buku sebanyak 1 eksemplar (dipanggil di dalam transaksi).
     * Menolak dengan ValidationException bila stok habis, agar stok tidak
     * pernah negatif. lockForUpdate menjaga pengurangan tetap atomik.
     */
    private function kurangiStokBuku(int $koleksiBukuId): void
    {
        $buku = KoleksiBuku::lockForUpdate()->find($koleksiBukuId);

        if (! $buku || (int) $buku->stok < 1) {
            throw ValidationException::withMessages([
                'koleksi_buku_id' => 'Stok buku ini habis, tidak dapat dipinjam.',
            ]);
        }

        $buku->decrement('stok');
    }

    /**
     * F4: Kembalikan stok buku sebanyak 1 eksemplar (dipanggil di dalam transaksi).
     */
    private function tambahStokBuku(int $koleksiBukuId): void
    {
        KoleksiBuku::find($koleksiBukuId)?->increment('stok');
    }

    /**
     * Tab yang aktif pada halaman daftar: aktif | riwayat | semua.
     * Parameter tab yang tidak valid/absen dipetakan dari parameter status
     * lama (dipinjam -> aktif, dikembalikan -> riwayat) agar tautan dan
     * bookmark lama tetap bekerja.
     */
    private function tabAktif(Request $request): string
    {
        $tab = $request->input('tab');
        if (in_array($tab, ['aktif', 'riwayat', 'semua'], true)) {
            return $tab;
        }

        return match ($request->input('status')) {
            'dipinjam'     => 'aktif',
            'dikembalikan' => 'riwayat',
            default        => 'semua',
        };
    }

    /**
     * Nilai kolom status yang sesuai tab aktif (null = tanpa filter status).
     */
    private function statusDariTab(Request $request): ?string
    {
        return match ($this->tabAktif($request)) {
            'aktif'   => 'dipinjam',
            'riwayat' => 'dikembalikan',
            default   => null,
        };
    }

    public function index(Request $request)
    {
        $tab = $this->tabAktif($request);

        $query = PeminjamanBuku::with(['peminjam', 'koleksiBuku']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjam', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            })->orWhereHas('koleksiBuku', function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%");
            });
        }

        // Kondisi status berasal dari tab (menggantikan filter status lama)
        $statusTab = $this->statusDariTab($request);
        if ($statusTab) {
            $query->where('status', $statusTab);
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_pinjam', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_pinjam', '<=', $request->end_date);
        }

        // Urutan bawaan per tab; tab "semua" mempertahankan perilaku lama.
        if ($tab === 'aktif') {
            // Paling mendesak dulu: yang sudah melewati jatuh tempo,
            // lalu yang jatuh temponya paling dekat.
            $query->orderByRaw('CASE WHEN tanggal_kembali IS NOT NULL AND tanggal_kembali < ? THEN 0 ELSE 1 END', [Carbon::today()->toDateString()])
                  ->orderByRaw('tanggal_kembali IS NULL')
                  ->orderBy('tanggal_kembali', 'asc');
        } elseif ($tab === 'riwayat') {
            $query->orderBy('tanggal_kembali_aktual', 'desc')
                  ->orderBy('tanggal_pinjam', 'desc');
        } else {
            $query->orderBy('tanggal_pinjam', 'desc');
        }

        $perPage      = (int) $request->input('per_page', 10);
        $peminjamans  = $query->paginate($perPage)->appends($request->except('page'));

        // Lencana pada tab Sedang Dipinjam: pinjaman aktif yang terlambat
        $jumlahTerlambat = PeminjamanBuku::where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', Carbon::today())->count();

        $totalPeminjaman = PeminjamanBuku::count();
        $sedangDipinjam  = PeminjamanBuku::where('status', 'dipinjam')->count();
        $sudahKembali    = PeminjamanBuku::where('status', 'dikembalikan')->count();
        $bulanIni        = PeminjamanBuku::whereMonth('tanggal_pinjam', Carbon::now()->month)
                            ->whereYear('tanggal_pinjam', Carbon::now()->year)->count();

        return view('dashboard.peminjaman-buku.index', compact(
            'peminjamans', 'totalPeminjaman', 'sedangDipinjam', 'sudahKembali', 'bulanIni',
            'tab', 'jumlahTerlambat'
        ));
    }

    public function export(Request $request)
    {
        try {
            return Excel::download(
                new PeminjamanBukuExport(
                    $request->input('start_date'),
                    $request->input('end_date'),
                    // Status mengikuti tab yang aktif di halaman index
                    $this->statusDariTab($request),
                    $request->input('search')
                ),
                'peminjaman_buku_' . now()->format('Ymd_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    public function create()
    {
        $peminjams  = Peminjam::orderBy('nama')->get();
        $koleksiBukus = KoleksiBuku::orderBy('judul')->get();
        return view('dashboard.peminjaman-buku.create', compact('peminjams', 'koleksiBukus'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'koleksi_buku_id' => 'required|exists:koleksi_buku,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan',
        ], [
            'peminjam_id.required'   => 'Peminjam wajib dipilih.',
            'peminjam_id.exists'     => 'Peminjam tidak ditemukan.',
            'koleksi_buku_id.required' => 'Buku wajib dipilih.',
            'koleksi_buku_id.exists'   => 'Buku tidak ditemukan.',
            'tanggal_pinjam.required'  => 'Tanggal pinjam wajib diisi.',
            'status.required'          => 'Status wajib dipilih.',
        ]);

        // F3: tanggal kembali aktual otomatis mengikuti status
        $validated['tanggal_kembali_aktual'] = $validated['status'] === 'dikembalikan'
            ? Carbon::today()
            : null;

        try {
            // F4: peminjaman aktif mengurangi stok buku terkait sebanyak 1
            $peminjamanBaru = null;
            DB::transaction(function () use ($validated, &$peminjamanBaru) {
                $peminjamanBaru = PeminjamanBuku::create($validated);

                if ($validated['status'] === 'dipinjam') {
                    $this->kurangiStokBuku((int) $validated['koleksi_buku_id']);
                }
            });
            LogAktivitas::catat('dibuat', $peminjamanBaru, LogAktivitas::deskripsi('dibuat', 'peminjaman buku', $peminjamanBaru));
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil ditambahkan!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(PeminjamanBuku $peminjamanBuku)
    {
        $peminjamanBuku->load(['peminjam', 'koleksiBuku']);
        return view('dashboard.peminjaman-buku.show', compact('peminjamanBuku'));
    }

    public function edit(PeminjamanBuku $peminjamanBuku)
    {
        $peminjams  = Peminjam::orderBy('nama')->get();
        $koleksiBukus = KoleksiBuku::orderBy('judul')->get();
        return view('dashboard.peminjaman-buku.edit', compact('peminjamanBuku', 'peminjams', 'koleksiBukus'));
    }

    public function update(Request $request, PeminjamanBuku $peminjamanBuku)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'koleksi_buku_id' => 'required|exists:koleksi_buku,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'status'          => 'required|in:dipinjam,dikembalikan',
        ], [
            'peminjam_id.required'   => 'Peminjam wajib dipilih.',
            'koleksi_buku_id.required' => 'Buku wajib dipilih.',
            'tanggal_pinjam.required'  => 'Tanggal pinjam wajib diisi.',
            'status.required'          => 'Status wajib dipilih.',
        ]);

        // F3: isi aktual saat berubah menjadi 'dikembalikan' (bila belum terisi),
        // kosongkan saat kembali menjadi 'dipinjam'
        if ($validated['status'] === 'dikembalikan') {
            $validated['tanggal_kembali_aktual'] = $peminjamanBuku->tanggal_kembali_aktual ?? Carbon::today();
        } else {
            $validated['tanggal_kembali_aktual'] = null;
        }

        // F4: transisi stok dihitung dari status & buku LAMA vs BARU agar tidak dobel hitung.
        // - Aktif lama keluar dari buku lama (status berubah ke 'dikembalikan'
        //   ATAU buku diganti selagi aktif): buku lama +1.
        // - Masuk aktif ke buku baru (sebelumnya 'dikembalikan' ATAU buku
        //   diganti selagi aktif): buku baru -1 (dengan penjagaan stok habis).
        // - Aktif -> aktif buku sama, atau tidak aktif -> tidak aktif: stok tetap.
        $statusLama = $peminjamanBuku->status;
        $bukuLamaId = (int) $peminjamanBuku->koleksi_buku_id;
        $statusBaru = $validated['status'];
        $bukuBaruId = (int) $validated['koleksi_buku_id'];

        $keluarDariBukuLama = $statusLama === 'dipinjam'
            && ($statusBaru !== 'dipinjam' || $bukuBaruId !== $bukuLamaId);
        $masukKeBukuBaru = $statusBaru === 'dipinjam'
            && ($statusLama !== 'dipinjam' || $bukuBaruId !== $bukuLamaId);

        try {
            DB::transaction(function () use ($peminjamanBuku, $validated, $keluarDariBukuLama, $masukKeBukuBaru, $bukuLamaId, $bukuBaruId) {
                // Kurangi dulu (dengan penjagaan stok) sebelum menambah, agar
                // kegagalan validasi membatalkan seluruh transaksi.
                if ($masukKeBukuBaru) {
                    $this->kurangiStokBuku($bukuBaruId);
                }
                if ($keluarDariBukuLama) {
                    $this->tambahStokBuku($bukuLamaId);
                }

                $peminjamanBuku->update($validated);
            });
            LogAktivitas::catat('diubah', $peminjamanBuku, LogAktivitas::deskripsi('diubah', 'peminjaman buku', $peminjamanBuku));
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil diperbarui!');
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui data: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Kembalikan satu klik dari daftar: status menjadi 'dikembalikan',
     * tanggal kembali aktual diisi hari ini, dan stok buku bertambah 1
     * seperti transisi aktif -> dikembalikan pada update(). Idempoten:
     * yang sudah dikembalikan tidak menambah stok lagi.
     */
    public function kembalikan(PeminjamanBuku $peminjamanBuku)
    {
        $berhasil = DB::transaction(function () use ($peminjamanBuku) {
            $terkunci = PeminjamanBuku::lockForUpdate()->findOrFail($peminjamanBuku->id);

            if ($terkunci->status === 'dikembalikan') {
                return false;
            }

            if ($terkunci->status === 'dipinjam') {
                $this->tambahStokBuku((int) $terkunci->koleksi_buku_id);
            }

            $terkunci->update([
                'status'                 => 'dikembalikan',
                'tanggal_kembali_aktual' => Carbon::today(),
            ]);
            $peminjamanBuku->refresh();

            return true;
        });

        if (! $berhasil) {
            return redirect()->back()->with('error', 'Peminjaman buku ini sudah dikembalikan.');
        }

        LogAktivitas::catat('diubah', $peminjamanBuku, LogAktivitas::deskripsi('diubah', 'peminjaman buku', $peminjamanBuku));

        return redirect()->back()->with('success', 'Peminjaman buku berhasil dikembalikan.');
    }

    public function destroy(PeminjamanBuku $peminjamanBuku)
    {
        try {
            // F4: menghapus peminjaman yang masih aktif mengembalikan stok buku +1
            DB::transaction(function () use ($peminjamanBuku) {
                if ($peminjamanBuku->status === 'dipinjam') {
                    $this->tambahStokBuku((int) $peminjamanBuku->koleksi_buku_id);
                }

                $peminjamanBuku->delete();
            });
            LogAktivitas::catat('dihapus', $peminjamanBuku, LogAktivitas::deskripsi('dihapus', 'peminjaman buku', $peminjamanBuku));
            return redirect()->route('peminjaman-buku.index')
                ->with('success', 'Data peminjaman buku berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus data: ' . $e->getMessage());
        }
    }
}
