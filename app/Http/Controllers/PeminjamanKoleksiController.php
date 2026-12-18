<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanKoleksi;
use App\Support\LogAktivitas;
use App\Models\Peminjam;
use App\Models\KoleksiMuseum;
use Illuminate\Http\Request;
use App\Exports\PeminjamanKoleksiExport;
use App\Imports\PeminjamanKoleksiImport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PeminjamanKoleksiController extends Controller
{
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

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $tab = $this->tabAktif($request);

        $query = PeminjamanKoleksi::with(['peminjam', 'koleksiMuseum.kategori']);

        // Kondisi status berasal dari tab (menggantikan filter status lama)
        $statusTab = $this->statusDariTab($request);
        if ($statusTab) {
            $query->where('status', $statusTab);
        }

        // Filter pencarian
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('peminjam', function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%");
            })->orWhereHas('koleksiMuseum', function ($q) use ($search) {
                $q->where('nama_koleksi', 'like', "%{$search}%");
            })->orWhere('nomor_regis', 'like', "%{$search}%");
        }

        // Filter tanggal
        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_peminjaman', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_peminjaman', '<=', $request->end_date);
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
                  ->orderBy('tanggal_peminjaman', 'desc');
        } else {
            $query->orderBy('tanggal_peminjaman', 'desc');
        }

        $peminjamans = $query->paginate(10)->withQueryString();

        // Lencana pada tab Sedang Dipinjam: pinjaman aktif yang terlambat
        $jumlahTerlambat = PeminjamanKoleksi::where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', Carbon::today())->count();

        return view('dashboard.peminjaman-koleksi.index', compact('peminjamans', 'tab', 'jumlahTerlambat'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $peminjams   = Peminjam::orderBy('nama')->get();
        $koleksiMuseums = KoleksiMuseum::with('kategori')->orderBy('nama_koleksi')->get();
        return view('dashboard.peminjaman-koleksi.create', compact('peminjams', 'koleksiMuseums'));
    }

    /**
     * Pastikan koleksi tidak sedang dipinjam oleh peminjaman aktif lain
     * dan status master koleksi tidak sedang 'dipinjam'.
     *
     * @param  int                        $koleksiMuseumId
     * @param  PeminjamanKoleksi|null     $peminjamanSaatIni  Peminjaman yang sedang diedit (dikecualikan dari pengecekan).
     */
    private function pastikanKoleksiTersedia(int $koleksiMuseumId, ?PeminjamanKoleksi $peminjamanSaatIni = null): void
    {
        $query = PeminjamanKoleksi::where('koleksi_museum_id', $koleksiMuseumId)
            ->where('status', 'dipinjam');

        if ($peminjamanSaatIni) {
            $query->where('id', '!=', $peminjamanSaatIni->id);
        }

        $dipinjamPeminjamanLain = $query->exists();

        // Status master 'dipinjam' ikut menghalangi, kecuali bila peminjaman
        // yang sedang diedit inilah yang sedang menahan koleksi tersebut.
        $ditahanOlehPeminjamanIni = $peminjamanSaatIni
            && (int) $peminjamanSaatIni->koleksi_museum_id === $koleksiMuseumId
            && $peminjamanSaatIni->status === 'dipinjam';

        $koleksi = KoleksiMuseum::find($koleksiMuseumId);
        $statusMasterDipinjam = $koleksi
            && $koleksi->status === 'dipinjam'
            && ! $ditahanOlehPeminjamanIni;

        if ($dipinjamPeminjamanLain || $statusMasterDipinjam) {
            throw ValidationException::withMessages([
                'koleksi_museum_id' => 'Koleksi ini sedang dipinjam dan belum dikembalikan.',
            ]);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id'       => 'required|exists:peminjams,id',
            'koleksi_museum_id'   => 'required|exists:koleksi_museums,id',
            'tanggal_peminjaman'  => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_peminjaman',
            'status'              => 'nullable|string|in:dipinjam,dikembalikan',
        ], [
            'peminjam_id.required'     => 'Peminjam wajib dipilih.',
            'peminjam_id.exists'       => 'Peminjam tidak ditemukan.',
            'koleksi_museum_id.required' => 'Koleksi museum wajib dipilih.',
            'koleksi_museum_id.exists'   => 'Koleksi museum tidak ditemukan.',
            'tanggal_peminjaman.required'=> 'Tanggal peminjaman wajib diisi.',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = 'dipinjam';
        }

        // F3: tanggal kembali aktual otomatis mengikuti status
        $validated['tanggal_kembali_aktual'] = $validated['status'] === 'dikembalikan'
            ? Carbon::today()
            : null;

        // Koleksi yang masih dipinjam tidak boleh dipinjam lagi
        if ($validated['status'] === 'dipinjam') {
            $this->pastikanKoleksiTersedia((int) $validated['koleksi_museum_id']);
        }

        $peminjaman = PeminjamanKoleksi::create($validated);

        // Sinkronkan status koleksi di data master
        $peminjaman->koleksiMuseum?->sinkronkanStatusPeminjaman();

        LogAktivitas::catat('dibuat', $peminjaman, LogAktivitas::deskripsi('dibuat', 'peminjaman koleksi', $peminjaman));

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(PeminjamanKoleksi $peminjamanKoleksi)
    {
        $peminjamanKoleksi->load(['peminjam', 'koleksiMuseum.kategori']);
        return view('dashboard.peminjaman-koleksi.show', compact('peminjamanKoleksi'));
    }

    /**
     * Cetak Berita Acara Peminjaman Koleksi (print view browser, F12).
     */
    public function cetakBeritaAcara(int $id)
    {
        $peminjamanKoleksi = PeminjamanKoleksi::with(['peminjam', 'koleksiMuseum.kategori'])->findOrFail($id);
        return view('dashboard.peminjaman-koleksi.cetak-berita-acara', compact('peminjamanKoleksi'));
    }

    /**
     * Show the form for editing the resource.
     */
    public function edit(PeminjamanKoleksi $peminjamanKoleksi)
    {
        $peminjams   = Peminjam::orderBy('nama')->get();
        $koleksiMuseums = KoleksiMuseum::with('kategori')->orderBy('nama_koleksi')->get();
        return view('dashboard.peminjaman-koleksi.edit', compact('peminjamanKoleksi', 'peminjams', 'koleksiMuseums'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PeminjamanKoleksi $peminjamanKoleksi)
    {
        $validated = $request->validate([
            'peminjam_id'       => 'required|exists:peminjams,id',
            'koleksi_museum_id'   => 'required|exists:koleksi_museums,id',
            'tanggal_peminjaman'  => 'required|date',
            'tanggal_kembali'=> 'nullable|date|after_or_equal:tanggal_peminjaman',
            'status'              => 'nullable|string|in:dipinjam,dikembalikan',
        ], [
            'peminjam_id.required'     => 'Peminjam wajib dipilih.',
            'peminjam_id.exists'       => 'Peminjam tidak ditemukan.',
            'koleksi_museum_id.required' => 'Koleksi museum wajib dipilih.',
            'tanggal_peminjaman.required'=> 'Tanggal peminjaman wajib diisi.',
        ]);

        $koleksiLamaId = (int) $peminjamanKoleksi->koleksi_museum_id;
        $koleksiBaruId = (int) $validated['koleksi_museum_id'];
        $statusBaru    = $validated['status'] ?? $peminjamanKoleksi->status;

        // Bila hasil edit berstatus aktif, koleksi tujuan harus tersedia
        if ($statusBaru === 'dipinjam') {
            $this->pastikanKoleksiTersedia($koleksiBaruId, $peminjamanKoleksi);
        }

        // F3: isi aktual saat berubah menjadi 'dikembalikan' (bila belum terisi),
        // kosongkan saat kembali menjadi 'dipinjam'
        if ($statusBaru === 'dikembalikan') {
            $validated['tanggal_kembali_aktual'] = $peminjamanKoleksi->tanggal_kembali_aktual ?? Carbon::today();
        } elseif ($statusBaru === 'dipinjam') {
            $validated['tanggal_kembali_aktual'] = null;
        }

        $peminjamanKoleksi->update($validated);

        // Sinkronkan status koleksi lama dan koleksi baru di data master
        KoleksiMuseum::find($koleksiLamaId)?->sinkronkanStatusPeminjaman();
        if ($koleksiBaruId !== $koleksiLamaId) {
            KoleksiMuseum::find($koleksiBaruId)?->sinkronkanStatusPeminjaman();
        }

        LogAktivitas::catat('diubah', $peminjamanKoleksi, LogAktivitas::deskripsi('diubah', 'peminjaman koleksi', $peminjamanKoleksi));

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil diperbarui.');
    }

    /**
     * Kembalikan satu klik dari daftar: status menjadi 'dikembalikan' dan
     * tanggal kembali aktual diisi hari ini, lalu status koleksi di data
     * master disinkronkan seperti pada update() — koleksi kembali ke
     * status_sebelum_dipinjam (mis. 'dipamerkan') lewat
     * KoleksiMuseum::sinkronkanStatusPeminjaman(), karena tidak ada
     * observer/booted yang menjalankannya otomatis. Idempoten.
     */
    public function kembalikan(PeminjamanKoleksi $peminjamanKoleksi)
    {
        $berhasil = DB::transaction(function () use ($peminjamanKoleksi) {
            $terkunci = PeminjamanKoleksi::lockForUpdate()->findOrFail($peminjamanKoleksi->id);

            if ($terkunci->status === 'dikembalikan') {
                return false;
            }

            $terkunci->update([
                'status'                 => 'dikembalikan',
                'tanggal_kembali_aktual' => Carbon::today(),
            ]);
            $peminjamanKoleksi->refresh();

            $terkunci->koleksiMuseum?->sinkronkanStatusPeminjaman();

            return true;
        });

        if (! $berhasil) {
            return redirect()->back()->with('error', 'Peminjaman koleksi ini sudah dikembalikan.');
        }

        LogAktivitas::catat('diubah', $peminjamanKoleksi, LogAktivitas::deskripsi('diubah', 'peminjaman koleksi', $peminjamanKoleksi));

        return redirect()->back()->with('success', 'Peminjaman koleksi berhasil dikembalikan.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PeminjamanKoleksi $peminjamanKoleksi)
    {
        $koleksi = $peminjamanKoleksi->koleksiMuseum;

        $peminjamanKoleksi->delete();

        // Bebaskan status koleksi di data master bila tidak ada peminjaman aktif lain
        $koleksi?->sinkronkanStatusPeminjaman();

        LogAktivitas::catat('dihapus', $peminjamanKoleksi, LogAktivitas::deskripsi('dihapus', 'peminjaman koleksi', $peminjamanKoleksi));

        return redirect()->route('peminjaman-koleksi.index')
            ->with('success', 'Data peminjaman koleksi berhasil dihapus.');
    }

    /**
     * Download template for import.
     */
    public function downloadTemplate()
    {
        try {
            return Excel::download(
                new PeminjamanKoleksiExport(null, null, true),
                'template_peminjaman_koleksi.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }

    /**
     * Export to Excel.
     */
    public function export(Request $request)
    {
        try {
            return Excel::download(
                new PeminjamanKoleksiExport(
                    $request->input('start_date'),
                    $request->input('end_date'),
                    false,
                    // Export mengikuti tab yang aktif di halaman index
                    $this->statusDariTab($request)
                ),
                'peminjaman_koleksi_' . now()->format('Ymd_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal export data: ' . $e->getMessage());
        }
    }

    /**
     * Import from Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'File harus dipilih',
            'file.mimes'    => 'File harus berformat .xlsx, .xls, atau .csv',
            'file.max'      => 'Ukuran file maksimal 5MB',
        ]);

        try {
            $file     = $request->file('file');
            $filename = rand() . '_' . $file->getClientOriginalName();
            $file->storeAs('temp', $filename, 'local');
            $path = storage_path('app/temp/' . $filename);

            $import = new PeminjamanKoleksiImport();
            Excel::import($import, $path);

            if (file_exists($path)) {
                unlink($path);
            }

            // Pola pelaporan sama seperti import Peminjaman Ruang:
            // sukses bila ada baris tersimpan, warning bila tidak ada sama sekali.
            if ($import->rowCount > 0) {
                $message = 'Berhasil mengimport ' . $import->rowCount . ' data!';
                if ($import->failCount > 0) {
                    $message .= ' ' . $import->failCount . ' baris gagal dan dilewati.';
                }

                return redirect()->route('peminjaman-koleksi.index')->with('success', $message);
            }

            $warning = 'Tidak ada data yang diimport. Periksa format file.';
            if ($import->failCount > 0) {
                $warning = 'Tidak ada data yang diimport. ' . $import->failCount . ' baris gagal dan dilewati. Periksa format file.';
            }

            return redirect()->route('peminjaman-koleksi.index')->with('warning', $warning);
        } catch (ValidationException $e) {
            return redirect()->back()->with('error', 'Validasi gagal: ' . json_encode($e->errors()));
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }
}
