<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\Information;
use Illuminate\Http\Request;

class PeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $siswa = auth()->user()->siswa;
        $search = $request->query('search');

        $baseQuery = Peminjaman::with('buku')
            ->where('siswa_id', $siswa->id)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('buku', fn($bq) => $bq->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_buku', 'like', "%{$search}%"));
            });

        $allPeminjamans = (clone $baseQuery)->get();

        $perPage = request()->get('per_page', 10);

        $peminjamans = (clone $baseQuery)
            ->orderByDesc('created_at')
            ->paginate($perPage)->withQueryString();

        $totalPeminjaman = $allPeminjamans->count();
        $menungguPersetujuan = $allPeminjamans->where('status', 'pending')->count();
        $sedangDipinjam = $allPeminjamans->where('status', 'dipinjam')->count();
        $sudahDikembalikan = $allPeminjamans->where('status', 'dikembalikan')->count();
        $terlambat = $allPeminjamans->filter(function($p) {
            $isOverdue = $p->status === 'dipinjam' && $p->tanggal_batas_kembali->lt(today());
            $wasLate = $p->status === 'dikembalikan' && $p->denda > 0;
            return $isOverdue || $wasLate;
        })->count();

        $dueToday = $allPeminjamans->where('status', 'dipinjam')
            ->filter(fn($p) => $p->tanggal_batas_kembali->isToday());

        $overdue = $allPeminjamans->where('status', 'dipinjam')
            ->filter(fn($p) => $p->tanggal_batas_kembali->lt(today()));

        // Ambil denda per hari dari database
        $dendaData = Information::where('key', 'denda')->first();
        $dendaPerHari = 0;
        if ($dendaData) {
            $content = json_decode($dendaData->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);
        }

        return view('siswa.peminjaman', compact(
            'peminjamans', 'totalPeminjaman', 'menungguPersetujuan', 'sedangDipinjam',
            'sudahDikembalikan', 'terlambat', 'dueToday', 'overdue', 'dendaPerHari', 'search'
        ));
    }

    public function reportLost(Peminjaman $peminjaman)
    {
        $siswa = auth()->user()->siswa;

        if ($peminjaman->siswa_id !== $siswa->id || $peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman tidak valid.');
        }

        $peminjaman->update([
            'status' => 'hilang_pending'
        ]);

        return back()->with('success', 'Laporan buku hilang berhasil dikirim. Menunggu verifikasi admin.');
    }

    public function requestExtension(Request $request, Peminjaman $peminjaman)
    {
        $siswa = auth()->user()->siswa;

        if ($peminjaman->siswa_id !== $siswa->id || $peminjaman->status !== 'dipinjam') {
            return back()->with('error', 'Peminjaman tidak valid.');
        }

        if ($peminjaman->status_perpanjangan !== 'none' && $peminjaman->status_perpanjangan !== 'rejected') {
            return back()->with('error', 'Ada permintaan perpanjangan yang sedang diproses atau sudah disetujui.');
        }

        if ($peminjaman->tanggal_batas_kembali && $peminjaman->tanggal_batas_kembali->lt(today())) {
            return back()->with('error', 'Buku sudah melewati batas waktu pengembalian. Tidak bisa diperpanjang, silakan kembalikan ke perpustakaan.');
        }

        $request->validate([
            'days' => 'required|integer|min:1|max:14'
        ]);

        $peminjaman->update([
            'req_perpanjangan_hari' => $request->days,
            'status_perpanjangan' => 'pending'
        ]);

        return back()->with('success', 'Permintaan perpanjangan waktu berhasil dikirim. Menunggu persetujuan admin.');
    }
}
