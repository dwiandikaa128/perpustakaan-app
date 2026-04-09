<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Information;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class InformationController extends Controller
{
    public function update(Request $request)
    {
        $request->validate([
            'key' => 'required|in:panduan,denda',
            'content' => 'required',
        ]);

        Information::updateOrCreate(
            ['key' => $request->key],
            ['content' => $request->content]
        );

        // Jika yang diubah adalah denda, recalculate semua denda yang sudah tersimpan
        if ($request->key === 'denda') {
            $content = json_decode($request->content, true);
            $dendaPerHari = (float) ($content['denda_per_hari'] ?? 0);

            // Ambil semua peminjaman yang sudah dikembalikan
            $peminjamans = Peminjaman::where('status', 'dikembalikan')
                ->whereNotNull('tanggal_kembali')
                ->get();

            foreach ($peminjamans as $p) {
                $tanggalKembali = Carbon::parse($p->tanggal_kembali);
                $tanggalBatas = Carbon::parse($p->tanggal_batas_kembali);

                if ($tanggalKembali->gt($tanggalBatas)) {
                    $selisihHari = intval(abs($tanggalKembali->diffInDays($tanggalBatas)));
                    $dendaBaru = $selisihHari * $dendaPerHari;
                    $p->update(['denda' => $dendaBaru]);
                } else {
                    // Dikembalikan tepat waktu, denda = 0
                    $p->update(['denda' => 0]);
                }
            }
        }

        return redirect()->back()->with('success', 'Informasi berhasil diperbarui!');
    }
}
