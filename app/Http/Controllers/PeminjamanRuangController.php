<?php

namespace App\Http\Controllers;

use App\Models\PeminjamanRuang;
use App\Support\LogAktivitas;
use App\Models\Peminjam;
use App\Models\Ruang;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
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
        // Aturan overlap-nya hidup di PeminjamanRuang::adaBentrok() dan
        // dipakai bersama dengan import Excel agar tidak bisa berbeda.
        if (PeminjamanRuang::adaBentrok($ruangId, $tanggalPinjam, $tanggalKembali, $kecualiId)) {
            throw ValidationException::withMessages([
                'tanggal_pinjam' => 'Ruang ini sudah dipinjam pada rentang tanggal tersebut.',
            ]);
        }
    }

    /**
     * Tolak peminjaman untuk ruang yang dinonaktifkan admin
     * (Ruang.aktif = false, mis. sedang dalam perawatan).
     */
    private function pastikanRuangAktif(int $ruangId): void
    {
        $ruang = Ruang::find($ruangId);

        if ($ruang && ! $ruang->aktif) {
            throw ValidationException::withMessages([
                'ruang_id' => 'Ruang ini sedang nonaktif / dalam perawatan, tidak dapat dipinjam.',
            ]);
        }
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

    /**
     * Menampilkan daftar data peminjaman ruang.
     */
    public function index(Request $request)
    {
        $sort = $request->input('sort', 'desc');
        $tab  = $this->tabAktif($request);

        $query = PeminjamanRuang::with(['peminjam', 'ruang']);

        // Kondisi status berasal dari tab (menggantikan filter status lama)
        $statusTab = $this->statusDariTab($request);
        if ($statusTab) {
            $query->where('status', $statusTab);
        }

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
            $query->orderBy('tanggal_pinjam', $sort);
        }

        $perPage    = (int) $request->input('per_page', 10);
        $peminjaman = $query->paginate($perPage)->appends($request->except('page'));

        // Lencana pada tab Sedang Dipinjam: pinjaman aktif yang terlambat
        $jumlahTerlambat = PeminjamanRuang::where('status', 'dipinjam')
            ->whereDate('tanggal_kembali', '<', Carbon::today())->count();

        $totalPeminjaman = PeminjamanRuang::count();
        $bulanIniCount   = PeminjamanRuang::whereMonth('tanggal_pinjam', Carbon::now()->month)
                            ->whereYear('tanggal_pinjam', Carbon::now()->year)->count();
        $mingguIniCount  = PeminjamanRuang::whereBetween('tanggal_pinjam', [
                            Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])->count();
        $hariIniCount    = PeminjamanRuang::whereDate('tanggal_pinjam', Carbon::today())->count();

        return view('dashboard.peminjaman-ruang.index', compact(
            'peminjaman', 'totalPeminjaman', 'bulanIniCount', 'mingguIniCount', 'hariIniCount',
            'tab', 'jumlahTerlambat'
        ));
    }

    /**
     * Menampilkan form untuk membuat data baru.
     */
    public function create()
    {
        $peminjams = Peminjam::orderBy('nama')->get();
        // Ruang nonaktif tidak ditawarkan untuk peminjaman baru
        $ruangs      = Ruang::where('aktif', true)->orderBy('nama_ruang')->get();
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

        // Ruang nonaktif tidak dapat dipinjam + F13: peminjaman aktif tidak
        // boleh bentrok jadwal dengan peminjaman aktif lain
        if ($validated['status'] === 'dipinjam') {
            $this->pastikanRuangAktif((int) $validated['ruang_id']);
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

        // Ruang nonaktif tidak dapat dipinjam + F13: hasil edit yang berstatus
        // aktif tidak boleh bentrok jadwal (record ini sendiri dikecualikan
        // dari pemeriksaan). Peminjaman aktif lama atas ruang yang sama yang
        // sudah ada sebelum ruang dinonaktifkan tetap boleh diedit, jadi
        // pemeriksaan aktif hanya berlaku bila ruang diganti atau status
        // berubah menjadi 'dipinjam'.
        if ($statusBaru === 'dipinjam') {
            $sudahAdaSebelumnya = (int) $peminjamanRuang->ruang_id === (int) $validated['ruang_id']
                && $peminjamanRuang->status === 'dipinjam';
            if (! $sudahAdaSebelumnya) {
                $this->pastikanRuangAktif((int) $validated['ruang_id']);
            }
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
     * Kembalikan satu klik dari daftar: status menjadi 'dikembalikan' dan
     * tanggal kembali aktual diisi hari ini. Idempoten: yang sudah
     * dikembalikan tidak diubah lagi (tanggal aktual lama dipertahankan).
     */
    public function kembalikan(PeminjamanRuang $peminjamanRuang)
    {
        $berhasil = DB::transaction(function () use ($peminjamanRuang) {
            $terkunci = PeminjamanRuang::lockForUpdate()->findOrFail($peminjamanRuang->id);

            if ($terkunci->status === 'dikembalikan') {
                return false;
            }

            $terkunci->update([
                'status'                  => 'dikembalikan',
                'tanggal_kembali_aktual'  => Carbon::today(),
            ]);
            $peminjamanRuang->refresh();

            return true;
        });

        if (! $berhasil) {
            return redirect()->back()->with('error', 'Peminjaman ruang ini sudah dikembalikan.');
        }

        LogAktivitas::catat('diubah', $peminjamanRuang, LogAktivitas::deskripsi('diubah', 'peminjaman ruang', $peminjamanRuang));

        return redirect()->back()->with('success', 'Peminjaman ruang berhasil dikembalikan.');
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
        // Export mengikuti tab yang aktif di halaman index
        $status   = $this->statusDariTab($request);
        $fileName = 'peminjaman_ruang_' . now()->format('Ymd_His') . '.xlsx';
        return Excel::download(new PeminjamanRuangExport($from, $to, false, $status), $fileName);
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

