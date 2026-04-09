<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Peminjaman;
use App\Models\Information;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $siswa = $user->siswa;

        $totalPeminjaman = Peminjaman::where('siswa_id', $siswa->id)->count();
        $menungguPersetujuan = Peminjaman::where('siswa_id', $siswa->id)->where('status', 'pending')->count();
        $sedangDipinjam = Peminjaman::where('siswa_id', $siswa->id)->where('status', 'dipinjam')->count();
        $dikembalikan = Peminjaman::where('siswa_id', $siswa->id)->where('status', 'dikembalikan')->count();

        $bukuPopuler = Buku::withCount('peminjaman')
            ->orderByDesc('peminjaman_count')
            ->take(3)
            ->get();

        $peminjamanAktif = Peminjaman::with('buku')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'dipinjam')
            ->get();

        $aktivitasTerakhir = Peminjaman::with('buku')
            ->where('siswa_id', $siswa->id)
            ->latest()
            ->take(5)
            ->get();

        $panduan = Information::where('key', 'panduan')->first();
        $denda = Information::where('key', 'denda')->first();

        // Ambil denda per hari dari database
        $dendaPerHari = 0;
        if ($denda) {
            $dendaContent = json_decode($denda->content, true);
            $dendaPerHari = (float) ($dendaContent['denda_per_hari'] ?? 0);
        }

        $dueToday = Peminjaman::with('buku')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_batas_kembali', today())
            ->get();

        $overdue = Peminjaman::with('buku')
            ->where('siswa_id', $siswa->id)
            ->where('status', 'dipinjam')
            ->whereDate('tanggal_batas_kembali', '<', today())
            ->get();

        // Total kasus denda: buku yang dikembalikan terlambat + yang sedang terlambat
        $totalDenda = Peminjaman::where('siswa_id', $siswa->id)
            ->where(function ($q) {
                $q->where(function ($q2) {
                    $q2->where('status', 'dikembalikan')
                       ->whereColumn('tanggal_kembali', '>', 'tanggal_batas_kembali');
                })->orWhere(function ($q2) {
                    $q2->where('status', 'dipinjam')
                       ->whereDate('tanggal_batas_kembali', '<', today());
                })->orWhere('status', 'hilang');
            })->count();

        return view('siswa.dashboard', compact(
            'siswa', 'totalPeminjaman', 'menungguPersetujuan', 'sedangDipinjam', 'dikembalikan',
            'bukuPopuler', 'peminjamanAktif', 'aktivitasTerakhir',
            'panduan', 'denda', 'dueToday', 'overdue', 'totalDenda', 'dendaPerHari'
        ));
    }
}
