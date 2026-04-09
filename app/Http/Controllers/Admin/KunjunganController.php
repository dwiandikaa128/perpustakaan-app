<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kunjungan;
use App\Models\Siswa;
use App\Services\ActivityLogService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $tanggal = $request->query('tanggal', Carbon::today()->toDateString());

        $kunjungans = Kunjungan::with('siswa')
            ->whereDate('created_at', $tanggal)
            ->when($search, function ($q) use ($search) {
                $q->whereHas('siswa', fn($sq) => $sq->where('nama', 'like', "%{$search}%")
                    ->orWhere('nis', 'like', "%{$search}%"));
            })
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        // Statistik
        $hariIni = Kunjungan::whereDate('created_at', Carbon::today())->count();
        $mingguIni = Kunjungan::whereBetween('created_at', [
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        ])->count();
        $bulanIni = Kunjungan::whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();
        $totalSemua = Kunjungan::count();

        return view('admin.kunjungan.index', compact(
            'kunjungans', 'search', 'tanggal',
            'hariIni', 'mingguIni', 'bulanIni', 'totalSemua'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nis' => 'required|string',
            'tujuan' => 'nullable|string|max:255',
        ]);

        $siswa = Siswa::where('nis', $request->nis)->first();

        if (!$siswa) {
            return redirect()->back()->with('error', 'Siswa dengan NIS tersebut tidak ditemukan.');
        }

        $kunjungan = Kunjungan::create([
            'siswa_id' => $siswa->id,
            'tujuan' => $request->tujuan,
        ]);

        ActivityLogService::log('create', $kunjungan, "Mencatat kunjungan siswa: {$siswa->nama} (NIS: {$siswa->nis})");

        return redirect()->back()->with('success', "Kunjungan berhasil dicatat! Selamat datang, {$siswa->nama}.");
    }
}
