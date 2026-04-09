<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Peminjaman;
use App\Models\Information;
use App\Services\TelegramService;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategoriId = $request->query('kategori_id');

        $bukus = Buku::with('kategori')
            ->when($search, function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%")
                    ->orWhere('kode_buku', 'like', "%{$search}%");
            })
            ->when($kategoriId, fn($q) => $q->where('kategori_id', $kategoriId))
            ->orderBy('judul');

        $perPage = request()->get('per_page', 10);
        $bukus = $bukus->paginate($perPage)->withQueryString();

        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $siswa = auth()->user()->siswa;
        // Ambil buku yang sedang dipinjam ATAU sedang pending persetujuan
        $peminjamanAktif = Peminjaman::where('siswa_id', $siswa->id)
            ->whereIn('status', ['dipinjam', 'pending'])
            ->pluck('buku_id')
            ->toArray();

        // Ambil daftar buku yang statusnya pending (untuk tampilan tombol berbeda)
        $peminjamanPending = Peminjaman::where('siswa_id', $siswa->id)
            ->where('status', 'pending')
            ->pluck('buku_id')
            ->toArray();

        // Ambil denda per hari dari database
        $dendaInfo = Information::where('key', 'denda')->first();
        $dendaPerHari = 0;
        if ($dendaInfo) {
            $content = json_decode($dendaInfo->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);
        }

        return view('siswa.buku', compact('bukus', 'kategoris', 'search', 'kategoriId', 'peminjamanAktif', 'peminjamanPending', 'dendaPerHari'));
    }

    public function pinjam(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:buku,id',
        ]);

        $siswa = auth()->user()->siswa;
        $buku = Buku::findOrFail($request->buku_id);

        // Cek apakah siswa sudah mencapai batas maksimal peminjaman (misal: 3 buku)
        $activeLoansCount = Peminjaman::where('siswa_id', $siswa->id)
            ->whereIn('status', ['dipinjam', 'pending'])
            ->count();

        if ($activeLoansCount >= 3) {
            return redirect()->back()->with('error', 'Kamu sudah mencapai batas maksimal peminjaman (3 buku). Kembalikan buku sebelumnya untuk meminjam lagi.');
        }

        // Cek apakah sudah dipinjam atau sudah ada permintaan pending
        $alreadyBorrowed = Peminjaman::where('siswa_id', $siswa->id)
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['dipinjam', 'pending'])
            ->exists();

        if ($alreadyBorrowed) {
            return redirect()->back()->with('error', 'Kamu sudah meminjam atau mengajukan peminjaman buku ini.');
        }

        if ($buku->stok <= 0) {
            return redirect()->back()->with('error', 'Stok buku habis.');
        }

        // Buat permintaan peminjaman dengan status pending
        // tanggal_pinjam dan tanggal_batas_kembali belum diisi, akan diisi saat admin approve
        $peminjaman = Peminjaman::create([
            'siswa_id' => $siswa->id,
            'buku_id' => $buku->id,
            'tanggal_pinjam' => null,
            'tanggal_batas_kembali' => null,
            'status' => 'pending',
            'denda' => 0,
        ]);

        // Stok BELUM dikurangi — baru dikurangi saat admin menyetujui
        // Notifikasi Telegram BELUM dikirim — baru dikirim saat admin menyetujui

        return redirect()->back()->with('success', 'Permintaan peminjaman buku ' . $buku->judul . ' berhasil diajukan! Menunggu persetujuan admin.');
    }
}
