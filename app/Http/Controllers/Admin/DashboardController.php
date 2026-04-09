<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;
use App\Models\Kategori;
use App\Models\Kunjungan;
use App\Models\Information;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalBuku = Buku::count();
        $totalSiswa = Siswa::count();
        $totalPending = Peminjaman::where('status', 'pending')->count();
        $peminjamanAktif = Peminjaman::where('status', 'dipinjam')->count();
        $totalKembali = Peminjaman::where('status', 'dikembalikan')->count();

        $aktivitasTerakhir = Peminjaman::with(['siswa', 'buku'])
            ->latest()
            ->take(5)
            ->get();

        $bukuPerKategori = Kategori::withCount('buku')->get();

        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->take(3)
            ->get();

        $stokRendah = Buku::where('stok', '<=', 3)->get();

        $totalDenda = Peminjaman::whereIn('status', ['dikembalikan', 'hilang'])
            ->where('status_denda', 'lunas')
            ->where(function ($q) {
                $q->where('denda', '>', 0)->orWhere('denda_kerusakan', '>', 0);
            })
            ->selectRaw('SUM(denda + denda_kerusakan) as total')
            ->value('total') ?? 0;

        $panduan = Information::where('key', 'panduan')->first();
        $denda = Information::where('key', 'denda')->first();

        // ===== Chart Data =====

        // Tren Peminjaman 6 Bulan Terakhir (Line Chart)
        $peminjamanPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $count = Peminjaman::whereYear('created_at', $bulan->year)
                ->whereMonth('created_at', $bulan->month)
                ->count();
            $peminjamanPerBulan[] = [
                'bulan' => $bulan->translatedFormat('M Y'),
                'total' => $count,
            ];
        }

        // Buku per Kategori Chart (Doughnut)
        $kategoriChartData = Kategori::withCount('buku')
            ->having('buku_count', '>', 0)
            ->get()
            ->map(fn($k) => ['label' => $k->nama_kategori, 'count' => $k->buku_count]);

        // Pemasukan Denda per Bulan (Bar Chart)
        $dendaPerBulan = [];
        for ($i = 5; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $total = Peminjaman::whereIn('status', ['dikembalikan', 'hilang'])
                ->where('status_denda', 'lunas')
                ->whereYear('tanggal_bayar_denda', $bulan->year)
                ->whereMonth('tanggal_bayar_denda', $bulan->month)
                ->selectRaw('SUM(denda + denda_kerusakan) as total')
                ->value('total') ?? 0;
            $dendaPerBulan[] = [
                'bulan' => $bulan->translatedFormat('M Y'),
                'total' => (float) $total,
            ];
        }

        // Kunjungan hari ini (untuk card kecil)
        $kunjunganHariIni = Kunjungan::whereDate('created_at', Carbon::today())->count();

        return view('admin.dashboard', compact(
            'totalBuku', 'totalSiswa', 'totalPending', 'peminjamanAktif', 'totalKembali',
            'aktivitasTerakhir', 'bukuPerKategori', 'bukuPopuler', 'stokRendah',
            'totalDenda', 'panduan', 'denda',
            'peminjamanPerBulan', 'kategoriChartData', 'dendaPerBulan', 'kunjunganHariIni'
        ));
    }
}
