<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Buku;
use App\Models\Information;
use App\Models\Siswa;
use App\Services\TelegramService;
use App\Services\ActivityLogService;
use App\Exports\PeminjamanExport;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');
        $search = $request->query('search');
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');
        $tenggat = $request->query('tenggat');

        $query = Peminjaman::with(['siswa', 'buku'])
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($kelas, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $kelas)))
            ->when($jurusan, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $jurusan)))
            ->when($tenggat, function ($q) use ($tenggat) {
                if ($tenggat === 'hari_ini') {
                    $q->where('status', 'dipinjam')->whereDate('tanggal_batas_kembali', today());
                } elseif ($tenggat === 'minggu_ini') {
                    $q->where('status', 'dipinjam')
                      ->whereDate('tanggal_batas_kembali', '>=', today())
                      ->whereDate('tanggal_batas_kembali', '<=', today()->addDays(7));
                } elseif ($tenggat === 'terlambat') {
                    $q->where(function ($subq) {
                        $subq->where(function ($q1) {
                            $q1->where('status', 'dipinjam')->whereDate('tanggal_batas_kembali', '<', today());
                        })->orWhere(function ($q2) {
                            $q2->where('status', 'dikembalikan')->where('denda', '>', 0);
                        });
                    });
                }
            })
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    // Pencarian nama siswa dan judul buku
                    $q2->whereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$search}%"))
                       ->orWhereHas('buku', fn($bq) => $bq->where('judul', 'like', "%{$search}%"));

                    // Mapping nama bulan Indonesia & Inggris ke angka
                    $bulanMap = [
                        'januari' => '01', 'februari' => '02', 'maret' => '03', 'april' => '04',
                        'mei' => '05', 'juni' => '06', 'juli' => '07', 'agustus' => '08',
                        'september' => '09', 'oktober' => '10', 'november' => '11', 'desember' => '12',
                        'january' => '01', 'february' => '02', 'march' => '03',
                        'may' => '05', 'june' => '06', 'july' => '07', 'august' => '08',
                        'october' => '10', 'december' => '12',
                        'jan' => '01', 'feb' => '02', 'mar' => '03', 'apr' => '04',
                        'jun' => '06', 'jul' => '07', 'aug' => '08', 'agu' => '08',
                        'sep' => '09', 'okt' => '10', 'oct' => '10', 'nov' => '11', 'des' => '12', 'dec' => '12',
                    ];

                    $searchLower = strtolower(trim($search));
                    $searchClean = preg_replace('/\s+/', ' ', $searchLower);

                    // Cek apakah input adalah nama bulan (contoh: "maret", "mar")
                    if (isset($bulanMap[$searchLower])) {
                        $bulanNum = $bulanMap[$searchLower];
                        $q2->orWhereRaw("MONTH(tanggal_pinjam) = ?", [$bulanNum])
                           ->orWhereRaw("MONTH(tanggal_batas_kembali) = ?", [$bulanNum]);
                    }

                    // Cek format "5 maret", "5 mar", "05 maret 2026"
                    if (preg_match('/^(\d{1,2})\s+([a-z]+)\s*(\d{4})?$/', $searchClean, $m)) {
                        $hari = str_pad($m[1], 2, '0', STR_PAD_LEFT);
                        $namaBulan = $m[2];
                        $tahun = $m[3] ?? null;
                        if (isset($bulanMap[$namaBulan])) {
                            $bulanNum = $bulanMap[$namaBulan];
                            if ($tahun) {
                                $dateStr = "{$tahun}-{$bulanNum}-{$hari}";
                                $q2->orWhereDate('tanggal_pinjam', $dateStr)
                                   ->orWhereDate('tanggal_batas_kembali', $dateStr);
                            } else {
                                $q2->orWhereRaw("DAY(tanggal_pinjam) = ? AND MONTH(tanggal_pinjam) = ?", [(int)$hari, (int)$bulanNum])
                                   ->orWhereRaw("DAY(tanggal_batas_kembali) = ? AND MONTH(tanggal_batas_kembali) = ?", [(int)$hari, (int)$bulanNum]);
                            }
                        }
                    }

                    // Cek format tanggal standar (YYYY-MM-DD, DD/MM/YYYY)
                    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $search)) {
                        $q2->orWhereDate('tanggal_pinjam', $search)
                           ->orWhereDate('tanggal_batas_kembali', $search);
                    }
                    if (preg_match('/^(\d{1,2})\/(\d{1,2})\/(\d{4})$/', $search, $m)) {
                        $dateStr = "{$m[3]}-" . str_pad($m[2], 2, '0', STR_PAD_LEFT) . "-" . str_pad($m[1], 2, '0', STR_PAD_LEFT);
                        $q2->orWhereDate('tanggal_pinjam', $dateStr)
                           ->orWhereDate('tanggal_batas_kembali', $dateStr);
                    }

                    // Cek format bulan/tahun "03/2026" atau "maret 2026"
                    if (preg_match('/^(\d{1,2})\/(\d{4})$/', $search, $m)) {
                        $q2->orWhereRaw("MONTH(tanggal_pinjam) = ? AND YEAR(tanggal_pinjam) = ?", [(int)$m[1], (int)$m[2]])
                           ->orWhereRaw("MONTH(tanggal_batas_kembali) = ? AND YEAR(tanggal_batas_kembali) = ?", [(int)$m[1], (int)$m[2]]);
                    }
                    if (preg_match('/^([a-z]+)\s+(\d{4})$/', $searchClean, $m)) {
                        if (isset($bulanMap[$m[1]])) {
                            $bulanNum = (int)$bulanMap[$m[1]];
                            $tahun = (int)$m[2];
                            $q2->orWhereRaw("MONTH(tanggal_pinjam) = ? AND YEAR(tanggal_pinjam) = ?", [$bulanNum, $tahun])
                               ->orWhereRaw("MONTH(tanggal_batas_kembali) = ? AND YEAR(tanggal_batas_kembali) = ?", [$bulanNum, $tahun]);
                        }
                    }
                });
            })
            ->orderByDesc('created_at');

        $allPeminjamans = (clone $query)->get();

        $perPage = request()->get('per_page', 10);
        $peminjamans = $query->paginate($perPage)->withQueryString();

        $totalPeminjaman = $allPeminjamans->count();
        $totalPending = $allPeminjamans->where('status', 'pending')->count();
        $totalDipinjam = $allPeminjamans->where('status', 'dipinjam')->count();
        $totalDikembalikan = $allPeminjamans->where('status', 'dikembalikan')->count();
        $totalDenda = $allPeminjamans->sum(function ($p) { return (float)$p->denda + (float)$p->denda_kerusakan; });

        $kelasList = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $jurusanList = Siswa::select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');

        // Ambil denda per hari dari database
        $dendaInfo = Information::where('key', 'denda')->first();
        $dendaPerHari = 0;
        if ($dendaInfo) {
            $content = json_decode($dendaInfo->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);
        }

        return view('admin.peminjaman.index', compact('peminjamans', 'status', 'search', 'kelas', 'jurusan', 'tenggat', 'kelasList', 'jurusanList', 'totalPeminjaman', 'totalPending', 'totalDipinjam', 'totalDikembalikan', 'totalDenda', 'dendaPerHari'));
    }

    /**
     * Admin menyetujui permintaan peminjaman
     */
    public function approve(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        if ($peminjaman->buku->stok <= 0) {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Stok buku habis. Tidak bisa menyetujui peminjaman.');
        }

        $now = Carbon::now();

        $peminjaman->update([
            'tanggal_pinjam' => $now->toDateString(),
            'tanggal_batas_kembali' => $now->copy()->addDays(7)->toDateString(),
            'status' => 'dipinjam',
        ]);

        // Kurangi stok buku setelah disetujui
        $peminjaman->buku->decrement('stok');

        // Kirim notifikasi Telegram ke siswa bahwa peminjaman disetujui
        try {
            $telegramService = new TelegramService();
            $telegramService->sendApprovalNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram persetujuan: ' . $e->getMessage());
        }

        ActivityLogService::log('approve', $peminjaman, "Menyetujui peminjaman: {$peminjaman->siswa->nama} - {$peminjaman->buku->judul}");

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman buku ' . ($peminjaman->buku->judul ?? '') . ' oleh ' . ($peminjaman->siswa->nama ?? '') . ' berhasil disetujui!');
    }

    /**
     * Admin menolak permintaan peminjaman
     */
    public function reject(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'pending') {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Permintaan ini sudah diproses sebelumnya.');
        }

        $peminjaman->update([
            'status' => 'ditolak',
        ]);

        // Stok TIDAK dikurangi karena peminjaman ditolak

        // Kirim notifikasi Telegram ke siswa bahwa peminjaman ditolak
        try {
            $telegramService = new TelegramService();
            $telegramService->sendRejectionNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram penolakan: ' . $e->getMessage());
        }

        ActivityLogService::log('reject', $peminjaman, "Menolak peminjaman: {$peminjaman->siswa->nama} - {$peminjaman->buku->judul}");

        return redirect()->route('admin.peminjaman.index')->with('success', 'Peminjaman buku ' . ($peminjaman->buku->judul ?? '') . ' oleh ' . ($peminjaman->siswa->nama ?? '') . ' telah ditolak.');
    }

    public function returnBook(Peminjaman $peminjaman)
    {
        if ($peminjaman->status === 'dikembalikan') {
            return redirect()->route('admin.peminjaman.index')->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        $now = Carbon::now();
        $denda = 0;

        // Ambil denda per hari dari database
        $dendaInfo = Information::where('key', 'denda')->first();
        $dendaPerHari = 0;
        if ($dendaInfo) {
            $content = json_decode($dendaInfo->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);
        }

        if ($now->gt($peminjaman->tanggal_batas_kembali)) {
            $selisihHari = intval(abs($now->diffInDays($peminjaman->tanggal_batas_kembali)));
            $denda = $selisihHari * $dendaPerHari;
        }

        $peminjaman->update([
            'tanggal_kembali' => $now->toDateString(),
            'status' => 'dikembalikan',
            'denda' => $denda,
        ]);

        $peminjaman->buku->increment('stok');

        // Kirim notifikasi Telegram ke siswa bahwa buku sudah dikembalikan
        try {
            $telegramService = new TelegramService();
            $telegramService->sendReturnNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram pengembalian: ' . $e->getMessage());
        }

        ActivityLogService::log('return', $peminjaman, "Mengembalikan buku: {$peminjaman->siswa->nama} - {$peminjaman->buku->judul}" . ($denda > 0 ? " (Denda: Rp " . number_format($denda, 0, ',', '.') . ")" : ''));

        return redirect()->route('admin.peminjaman.index')->with('success', 'Buku berhasil dikembalikan!' . ($denda > 0 ? ' Denda: Rp ' . number_format($denda, 0, ',', '.') : ''));
    }

    public function exportPdf(Request $request)
    {
        $status = $request->query('status');
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');
        $tenggat = $request->query('tenggat');

        $peminjamans = Peminjaman::with(['siswa', 'buku'])
            ->when($status && $status !== 'semua', fn($q) => $q->where('status', $status))
            ->when($kelas, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $kelas)))
            ->when($jurusan, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $jurusan)))
            ->when($tenggat, function ($q) use ($tenggat) {
                if ($tenggat === 'hari_ini') {
                    $q->where('status', 'dipinjam')->whereDate('tanggal_batas_kembali', today());
                } elseif ($tenggat === 'minggu_ini') {
                    $q->where('status', 'dipinjam')
                      ->whereDate('tanggal_batas_kembali', '>=', today())
                      ->whereDate('tanggal_batas_kembali', '<=', today()->addDays(7));
                } elseif ($tenggat === 'terlambat') {
                    $q->where(function ($subq) {
                        $subq->where(function ($q1) {
                            $q1->where('status', 'dipinjam')->whereDate('tanggal_batas_kembali', '<', today());
                        })->orWhere(function ($q2) {
                            $q2->where('status', 'dikembalikan')->where('denda', '>', 0);
                        });
                    });
                }
            })
            ->orderByDesc('created_at')
            ->get();

        $pdf = Pdf::loadView('pdf.peminjaman-all', compact('peminjamans', 'status'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-peminjaman-' . now()->format('Y-m-d') . '.pdf');
    }

    public function exportExcel(Request $request)
    {
        $filters = [
            'status' => $request->query('status'),
            'kelas' => $request->query('kelas'),
            'jurusan' => $request->query('jurusan'),
        ];

        $export = new PeminjamanExport($filters);
        return $export->download('laporan-peminjaman-' . now()->format('Y-m-d') . '.xlsx');
    }

    /**
     * Admin verifikasi buku hilang (ditemukan kembali)
     */
    public function resolveLostVerify(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'hilang_pending') {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $peminjaman->update(['status' => 'dipinjam']);

        return redirect()->back()->with('success', 'Buku dikonfirmasi DITEMUKAN. Peminjaman dilanjutkan.');
    }

    /**
     * Admin verifikasi buku hilang (didenda/sah hilang)
     */
    public function resolveLostFine(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'hilang_pending') {
            return redirect()->back()->with('error', 'Status tidak valid.');
        }

        $request->validate([
            'denda_hilang' => 'required|numeric|min:0'
        ]);

        $peminjaman->update([
            'status' => 'hilang',
            'denda' => $request->denda_hilang
        ]);

        try {
            $telegramService = new TelegramService();
            $telegramService->sendLostBookFineNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram hilang: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Buku dinyatakan HILANG dan denda berhasil diterapkan.');
    }

    /**
     * Admin setujui perpanjangan waktu
     */
    public function approveExtension(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_perpanjangan !== 'pending' || !$peminjaman->req_perpanjangan_hari) {
            return redirect()->back()->with('error', 'Tidak ada permintaan perpanjangan.');
        }

        $peminjaman->update([
            'tanggal_batas_kembali' => Carbon::parse($peminjaman->tanggal_batas_kembali)->addDays($peminjaman->req_perpanjangan_hari)->toDateString(),
            'status_perpanjangan' => 'approved'
        ]);

        try {
            $telegramService = new TelegramService();
            $telegramService->sendExtensionApprovedNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram perpanjangan (approved): ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Perpanjangan waktu peminjaman disetujui.');
    }

    /**
     * Admin tolak perpanjangan waktu
     */
    public function rejectExtension(Peminjaman $peminjaman)
    {
        if ($peminjaman->status_perpanjangan !== 'pending') {
            return redirect()->back()->with('error', 'Tidak ada permintaan perpanjangan.');
        }

        $peminjaman->update([
            'status_perpanjangan' => 'rejected'
        ]);

        try {
            $telegramService = new TelegramService();
            $telegramService->sendExtensionRejectedNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram perpanjangan (rejected): ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Permintaan perpanjangan waktu ditolak.');
    }

    /**
     * Admin inspeksi kerusakan buku setelah dikembalikan
     */
    public function inspectDamage(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku belum dikembalikan, tidak bisa dicek kerusakan.');
        }

        $request->validate([
            'kerusakan_jenis' => 'required|string|max:255',
            'kerusakan_deskripsi' => 'nullable|string|max:1000',
            'denda_kerusakan' => 'required|numeric|min:0',
            'kerusakan_foto' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $fotoPath = null;
        if ($request->hasFile('kerusakan_foto')) {
            $fotoPath = $request->file('kerusakan_foto')->store('damage', 'public');
        }

        $peminjaman->update([
            'kerusakan_jenis' => $request->kerusakan_jenis,
            'kerusakan_deskripsi' => $request->kerusakan_deskripsi,
            'denda_kerusakan' => $request->denda_kerusakan,
            'kerusakan_foto' => $fotoPath,
        ]);

        // Kirim notifikasi Telegram ke siswa tentang kerusakan & denda
        try {
            $telegramService = new TelegramService();
            $telegramService->sendDamageNotification($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi Telegram kerusakan: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Data kerusakan buku berhasil disimpan dan notifikasi denda kerusakan dikirim ke siswa.');
    }

    /**
     * Admin mengirim notifikasi pengingat keterlambatan via Telegram
     */
    public function sendOverdueNotification(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dipinjam') {
            return redirect()->back()->with('error', 'Buku ini tidak dalam status dipinjam.');
        }

        if (!$peminjaman->tanggal_batas_kembali || $peminjaman->tanggal_batas_kembali->gt(today())) {
            return redirect()->back()->with('error', 'Buku ini belum mencapai batas waktu pengembalian.');
        }

        // Hitung estimasi denda
        $dendaInfo = Information::where('key', 'denda')->first();
        $dendaPerHari = 0;
        if ($dendaInfo) {
            $content = json_decode($dendaInfo->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);
        }

        $hariTerlambat = intval(abs(now()->diffInDays($peminjaman->tanggal_batas_kembali)));
        $estimasiDenda = $hariTerlambat * $dendaPerHari;

        try {
            $telegramService = new TelegramService();
            $result = $telegramService->sendOverdueReminder($peminjaman, $estimasiDenda);

            if ($result) {
                return redirect()->back()->with('success', 'Notifikasi keterlambatan berhasil dikirim ke ' . ($peminjaman->siswa->nama ?? 'siswa') . ' via Telegram.');
            } else {
                return redirect()->back()->with('error', 'Gagal mengirim notifikasi. Pastikan siswa sudah mengatur Telegram Chat ID.');
            }
        } catch (\Exception $e) {
            \Log::error('Gagal kirim notifikasi keterlambatan: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Gagal mengirim notifikasi: ' . $e->getMessage());
        }
    }

    /**
     * Admin menandai buku tidak ada kerusakan setelah inspeksi
     */
    public function markNoDamage(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'dikembalikan') {
            return redirect()->back()->with('error', 'Buku belum dikembalikan.');
        }

        $peminjaman->update([
            'kerusakan_jenis' => 'Tidak Ada Kerusakan',
            'kerusakan_deskripsi' => null,
            'denda_kerusakan' => 0,
        ]);

        ActivityLogService::log('update', $peminjaman, "Inspeksi buku selesai (tidak ada kerusakan): {$peminjaman->siswa->nama} - {$peminjaman->buku->judul}");

        return redirect()->back()->with('success', 'Buku telah dicek dan tidak ditemukan kerusakan.');
    }
}
