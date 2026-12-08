<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuang;
use App\Support\LogAktivitas;
use App\Models\Peminjam;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PeminjamanRuangExport;
use App\Imports\PeminjamanRuangImport;

class PeminjamanRuangController extends Controller
{
    /**
     * F13: Tolak peminjaman ruang bila ada peminjaman AKTIF ('dipinjam') lain
     * untuk ruang yang sama yang rentang tanggalnya tumpang tindih.
     * Rentang memakai tanggal_pinjam s/d tanggal_kembali (jatuh tempo);
     * tanggal_kembali kosong diperlakukan sebagai satu hari (tanggal_pinjam).
     * Kondisi overlap: existing.tanggal_pinjam <= requested.tanggal_kembali
     * DAN existing.tanggal_kembali >= requested.tanggal_pinjam.
     * Peminjaman berstatus 'dikembalikan' diabaikan.
     */
    private function pastikanJadwalRuangTidakBentrok(int $ruangId, string $tanggalPinjam, ?string $tanggalKembali, ?int $kecualiId = null): void
    {
        $akhirDiminta = $tanggalKembali ?? $tanggalPinjam;

        $bentrok = PeminjamanRuang::where('ruang_id', $ruangId)
            ->where('status', 'dipinjam')
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->whereDate('tanggal_pinjam', '<=', $akhirDiminta)
            ->where(function ($q) use ($tanggalPinjam) {
                $q->whereDate('tanggal_kembali', '>=', $tanggalPinjam)
                    ->orWhere(function ($q2) use ($tanggalPinjam) {
                        // Baris lama tanpa tanggal_kembali: dianggap hanya
                        // memakai ruang pada hari tanggal_pinjam-nya.
                        $q2->whereNull('tanggal_kembali')
                            ->whereDate('tanggal_pinjam', '>=', $tanggalPinjam);
                    });
            })
            ->exists();

        if ($bentrok) {
            throw ValidationException::withMessages([
                'tanggal_pinjam' => 'Ruang ini sudah dipinjam pada rentang tanggal tersebut.',
            ]);
        }
    }

    /**
     * Menampilkan daftar data peminjaman ruang.
     */
    public function index(Request $request)
    {
        $sort  = $request->input('sort', 'desc');
        $query = PeminjamanRuang::with(['peminjam', 'ruang'])->orderBy('tanggal_pinjam', $sort);

        $start = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $end   = $request->input('tanggal_selesai') ?? $request->input('end_date');

        if ($start) $query->whereDate('tanggal_pinjam', '>=', $start);
        if ($end)   $query->whereDate('tanggal_pinjam', '<=', $end);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('peminjam', fn($q2) => $q2->where('nama', 'like', "%{$search}%"))
                  ->orWhere('nama_peminjam', 'like', "%{$search}%")
                  ->orWhere('dasar_peminjaman', 'like', "%{$search}%")
                  ->orWhere('keterangan', 'like', "%{$search}%");
            });
        }

        $perPage    = (int) $request->input('per_page', 10);
        $peminjaman = $query->paginate($perPage)->appends($request->except('page'));

        $totalPeminjaman = PeminjamanRuang::count();
        $bulanIniCount   = PeminjamanRuang::whereMonth('tanggal_pinjam', Carbon::now()->month)
                            ->whereYear('tanggal_pinjam', Carbon::now()->year)->count();
        $mingguIniCount  = PeminjamanRuang::whereBetween('tanggal_pinjam', [
                            Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $hariIniCount    = PeminjamanRuang::whereDate('tanggal_pinjam', Carbon::today())->count();

        return view('dashboard.peminjaman-ruang.index', compact(
            'peminjaman', 'totalPeminjaman', 'bulanIniCount', 'mingguIniCount', 'hariIniCount'
        ));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        $peminjams = Peminjam::orderBy('nama')->get();
        $ruangs      = Ruang::orderBy('nama_ruang')->get();
        return view('dashboard.peminjaman-ruang.create', compact('peminjams', 'ruangs'));
    }

    /**
     * Menyimpan data peminjaman baru ke database.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'ruang_id'        => 'required|exists:ruangs,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'dasar_peminjaman'=> 'required|string',
            'keterangan'      => 'nullable|string',
            'status'          => 'nullable|string',
        ], [
            'peminjam_id.required'    => 'Peminjam wajib dipilih.',
            'ruang_id.required'         => 'Ruang wajib dipilih.',
            'tanggal_pinjam.required'   => 'Tanggal pinjam wajib diisi.',
            'dasar_peminjaman.required' => 'Dasar peminjaman wajib diisi.',
        ]);

        if (empty($validated['status'])) {
            $validated['status'] = 'dipinjam';
        }

        // F13: peminjaman aktif tidak boleh bentrok jadwal dengan peminjaman aktif lain
        if ($validated['status'] === 'dipinjam') {
            $this->pastikanJadwalRuangTidakBentrok(
                (int) $validated['ruang_id'],
                $validated['tanggal_pinjam'],
                $validated['tanggal_kembali'] ?? null
            );
        }

        // F3: tanggal kembali aktual otomatis mengikuti status
        $validated['tanggal_kembali_aktual'] = $validated['status'] === 'dikembalikan'
            ? Carbon::today()
            : null;

        try {
            $peminjamanBaru = PeminjamanRuang::create($validated);
            LogAktivitas::catat('dibuat', $peminjamanBaru, LogAktivitas::deskripsi('dibuat', 'peminjaman ruang', $peminjamanBaru));
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil disimpan!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menyimpan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menampilkan detail data tertentu.
     */
    public function show(PeminjamanRuang $peminjamanRuang)
    {
        $peminjamanRuang->load(['peminjam', 'ruang']);
        return view('dashboard.peminjaman-ruang.show', compact('peminjamanRuang'));
    }

    /**
     * Cetak Bukti Peminjaman Ruang (print view browser, F12).
     */
    public function cetakBukti(int $id)
    {
        $peminjamanRuang = PeminjamanRuang::with(['peminjam', 'ruang'])->findOrFail($id);
        return view('dashboard.peminjaman-ruang.cetak-bukti', compact('peminjamanRuang'));
    }

    /**
     * Menampilkan form untuk mengedit data.
     */
    public function edit(PeminjamanRuang $peminjamanRuang)
    {
        $peminjams = Peminjam::orderBy('nama')->get();
        $ruangs      = Ruang::orderBy('nama_ruang')->get();
        return view('dashboard.peminjaman-ruang.edit', compact('peminjamanRuang', 'peminjams', 'ruangs'));
    }

    /**
     * Memperbarui data di database.
     */
    public function update(Request $request, PeminjamanRuang $peminjamanRuang)
    {
        $validated = $request->validate([
            'peminjam_id'   => 'required|exists:peminjams,id',
            'ruang_id'        => 'required|exists:ruangs,id',
            'tanggal_pinjam'  => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'dasar_peminjaman'=> 'required|string',
            'keterangan'      => 'nullable|string',
            'status'          => 'nullable|string',
        ], [
            'peminjam_id.required'    => 'Peminjam wajib dipilih.',
            'ruang_id.required'         => 'Ruang wajib dipilih.',
            'tanggal_pinjam.required'   => 'Tanggal pinjam wajib diisi.',
            'dasar_peminjaman.required' => 'Dasar peminjaman wajib diisi.',
        ]);

        // F3: isi aktual saat berubah menjadi 'dikembalikan' (bila belum terisi),
        // kosongkan saat kembali menjadi 'dipinjam'
        $statusBaru = $validated['status'] ?? $peminjamanRuang->status;

        // F13: hasil edit yang berstatus aktif tidak boleh bentrok jadwal
        // (record ini sendiri dikecualikan dari pemeriksaan)
        if ($statusBaru === 'dipinjam') {
            $this->pastikanJadwalRuangTidakBentrok(
                (int) $validated['ruang_id'],
                $validated['tanggal_pinjam'],
                $validated['tanggal_kembali'] ?? null,
                (int) $peminjamanRuang->id
            );
        }

        if ($statusBaru === 'dikembalikan') {
            $validated['tanggal_kembali_aktual'] = $peminjamanRuang->tanggal_kembali_aktual ?? Carbon::today();
        } elseif ($statusBaru === 'dipinjam') {
            $validated['tanggal_kembali_aktual'] = null;
        }

        try {
            $peminjamanRuang->update($validated);
            LogAktivitas::catat('diubah', $peminjamanRuang, LogAktivitas::deskripsi('diubah', 'peminjaman ruang', $peminjamanRuang));
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil diperbarui!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Menghapus data dari database.
     */
    public function destroy(PeminjamanRuang $peminjamanRuang)
    {
        try {
            $peminjamanRuang->delete();
            LogAktivitas::catat('dihapus', $peminjamanRuang, LogAktivitas::deskripsi('dihapus', 'peminjaman ruang', $peminjamanRuang));
            return redirect()->route('peminjaman-ruang.index')
                ->with('success', 'Data peminjaman ruang berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal menghapus: ' . $e->getMessage());
        }
    }

    /**
     * Export ke Excel.
     */
    public function export(Request $request)
    {
        $from     = $request->input('tanggal_mulai') ?? $request->input('start_date');
        $to       = $request->input('tanggal_selesai') ?? $request->input('end_date');
        $fileName = 'peminjaman_ruang_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new PeminjamanRuangExport($from, $to), $fileName);
    }

    /**
     * Import dari Excel/CSV.
     */
    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:xls,xlsx,csv']);

        try {
            $file     = $request->file('file');
            $filename = rand() . '_' . $file->getClientOriginalName();
            $file->storeAs('temp', $filename, 'local');
            $path = storage_path('app/temp/' . $filename);

            $import = new PeminjamanRuangImport();
            Excel::import($import, $path);

            if (file_exists($path)) unlink($path);

            // Pola pelaporan sama seperti import Peminjaman Koleksi:
            // jumlah sukses dan jumlah baris gagal sama-sama dilaporkan.
            if ($import->rowCount > 0) {
                $message = 'Berhasil mengimport ' . $import->rowCount . ' data!';
                if ($import->failCount > 0) {
                    $message .= ' ' . $import->failCount . ' baris gagal dan dilewati.';
                }

                return redirect()->back()->with('success', $message);
            }

            $warning = 'Tidak ada data yang diimport. Periksa format file.';
            if ($import->failCount > 0) {
                $warning = 'Tidak ada data yang diimport. ' . $import->failCount . ' baris gagal dan dilewati. Periksa format file.';
            }

            return redirect()->back()->with('warning', $warning);
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal import: ' . $e->getMessage());
        }
    }

    /**
     * Download template.
     */
    public function downloadTemplate()
    {
        try {
            // Template digenerate dari kelas export (mode template) agar
            // kolom & gayanya selalu sama dengan export dan kontrak import.
            return Excel::download(
                new PeminjamanRuangExport(null, null, true),
                'template_peminjaman_ruang.xlsx'
            );
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Gagal download template: ' . $e->getMessage());
        }
    }
}
