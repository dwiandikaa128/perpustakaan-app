<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Siswa;
use App\Services\ActivityLogService;
use App\Exports\DendaExport;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Services\TelegramService;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DendaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');

        $dendas = Peminjaman::with(['siswa', 'buku'])
            ->whereIn('status', ['dikembalikan', 'hilang'])
            ->where(function ($q) {
                $q->where('denda', '>', 0)->orWhere('denda_kerusakan', '>', 0);
            })
            ->when($kelas, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $kelas)))
            ->when($jurusan, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $jurusan)))
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->whereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$search}%"))
                       ->orWhereHas('buku', fn($bq) => $bq->where('judul', 'like', "%{$search}%"));
                });
            })
            ->orderByDesc('tanggal_kembali');

        $perPage = request()->get('per_page', 10);
        $dendas = $dendas->paginate($perPage)->withQueryString();

        $totalDenda = Peminjaman::whereIn('status', ['dikembalikan', 'hilang'])->where(function ($q) { $q->where('denda', '>', 0)->orWhere('denda_kerusakan', '>', 0); })->count();
        $totalUangDenda = Peminjaman::whereIn('status', ['dikembalikan', 'hilang'])->where('status_denda', 'lunas')->selectRaw('SUM(denda + denda_kerusakan) as total')->value('total') ?? 0;

        $kelasList = Siswa::select('kelas')->distinct()->orderBy('kelas')->pluck('kelas');
        $jurusanList = Siswa::select('jurusan')->distinct()->orderBy('jurusan')->pluck('jurusan');

        return view('admin.denda.index', compact('dendas', 'search', 'kelas', 'jurusan', 'kelasList', 'jurusanList', 'totalDenda', 'totalUangDenda'));
    }

    public function exportPdf(Request $request)
    {
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');

        $dendas = Peminjaman::with(['siswa', 'buku'])
            ->whereIn('status', ['dikembalikan', 'hilang'])
            ->where(function ($q) {
                $q->where('denda', '>', 0)->orWhere('denda_kerusakan', '>', 0);
            })
            ->when($kelas, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('kelas', $kelas)))
            ->when($jurusan, fn($q) => $q->whereHas('siswa', fn($sq) => $sq->where('jurusan', $jurusan)))
            ->orderByDesc('tanggal_kembali')
            ->get();

        $pdf = Pdf::loadView('pdf.denda-history', compact('dendas'));
        $pdf->setPaper('A4', 'landscape');

        return $pdf->download('laporan-denda-' . now()->format('Y-m-d') . '.pdf');
    }

    public function confirmPayment(Request $request, Peminjaman $peminjaman)
    {
        $request->validate([
            'bukti_pembayaran' => 'required|file|mimes:jpeg,png,jpg,pdf|max:2048',
        ]);

        if ($peminjaman->status_denda === 'lunas') {
            return redirect()->back()->with('error', 'Denda ini sudah dikonfirmasi lunas.');
        }

        $buktiPath = null;
        if ($request->hasFile('bukti_pembayaran')) {
            $buktiPath = $request->file('bukti_pembayaran')->store('bukti_pembayaran', 'public');
        }

        $peminjaman->update([
            'status_denda' => 'lunas',
            'tanggal_bayar_denda' => Carbon::now()->toDateString(),
            'bukti_pembayaran' => $buktiPath
        ]);

        ActivityLogService::log('update', $peminjaman, "Mengkonfirmasi pembayaran denda: {$peminjaman->siswa->nama} - {$peminjaman->buku->judul}");

        try {
            $telegramService = new TelegramService();
            $telegramService->sendPaymentReceiptPdf($peminjaman);
        } catch (\Exception $e) {
            \Log::error('Gagal kirim Bukti Pembayaran PDF Telegram: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Pembayaran denda berhasil dikonfirmasi. Bukti pembayaran akan dikirim via Telegram.');
    }

    public function exportExcel(Request $request)
    {
        $filters = [
            'kelas' => $request->query('kelas'),
            'jurusan' => $request->query('jurusan'),
        ];

        $export = new DendaExport($filters);
        return $export->download('laporan-denda-' . now()->format('Y-m-d') . '.xlsx');
    }
}

