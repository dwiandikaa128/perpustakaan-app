<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\Jurusan;
use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kelas = $request->query('kelas');
        $jurusan = $request->query('jurusan');

        $siswas = Siswa::with('user')
            ->when($search, function ($q) use ($search) {
                $q->where(function ($q2) use ($search) {
                    $q2->where('nama', 'like', "%{$search}%")
                        ->orWhere('nis', 'like', "%{$search}%")
                        ->orWhere('nisn', 'like', "%{$search}%");
                });
            })
            ->when($kelas, function ($q) use ($kelas) {
                $q->where('kelas', $kelas);
            })
            ->when($jurusan, function ($q) use ($jurusan) {
                $q->where('jurusan', $jurusan);
            })
            ->orderByDesc('created_at');

        $perPage = request()->get('per_page', 10);
        $siswas = $siswas->paginate($perPage)->withQueryString();

        $kelasList = Kelas::orderBy('nama_kelas')->pluck('nama_kelas');
        $jurusanList = Jurusan::orderBy('nama_jurusan')->pluck('nama_jurusan');

        return view('admin.siswa.index', compact('siswas', 'search', 'kelas', 'jurusan', 'kelasList', 'jurusanList'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'nis' => 'required|digits:4|unique:siswa,nis',
            'nisn' => 'required',
            'kelas' => 'required|max:50',
            'jurusan' => 'required|max:100',
        ]);

        $siswa = null;
        DB::transaction(function () use ($request, &$siswa) {
            $user = User::create([
                'email' => null,
                'password' => Hash::make($request->nisn),
                'role' => 'siswa',
            ]);

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'nama' => $request->nama,
                'nis' => $request->nis,
                'nisn' => $request->nisn,
                'kelas' => $request->kelas,
                'jurusan' => $request->jurusan,
            ]);
        });

        ActivityLogService::log('create', $siswa, "Menambahkan siswa baru: {$siswa->nama} (NIS: {$siswa->nis})");

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil ditambahkan!');
    }

    public function update(Request $request, Siswa $siswa)
    {
        $request->validate([
            'nama' => 'required|string|max:50',
            'nis' => 'required|digits:4|unique:siswa,nis,' . $siswa->id,
            'nisn' => 'required',
            'kelas' => 'required|max:50',
            'jurusan' => 'required|max:100',
            'telegram_id' => 'nullable|string|max:50',
        ]);

        $oldValues = $siswa->only('nama', 'nis', 'nisn', 'kelas', 'jurusan', 'telegram_id');

        DB::transaction(function () use ($request, $siswa) {
            $siswa->update($request->only('nama', 'nis', 'nisn', 'kelas', 'jurusan', 'telegram_id'));

            if ($siswa->wasChanged('nisn')) {
                $siswa->user->update([
                    'password' => Hash::make($request->nisn),
                ]);
            }
        });

        ActivityLogService::log('update', $siswa, "Mengubah data siswa: {$siswa->nama}", $oldValues, $siswa->only('nama', 'nis', 'nisn', 'kelas', 'jurusan', 'telegram_id'));

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil diperbarui!');
    }

    public function destroy(Siswa $siswa)
    {
        $activeLoan = $siswa->peminjaman()->whereIn('status', ['dipinjam', 'pending', 'hilang_pending'])->exists();
    if ($activeLoan) {
        return redirect()->route('admin.siswa.index')->with('error', 'Siswa tidak bisa dihapus karena masih punya peminjaman aktif atau permintaan yang belum diproses.');
    }
        ActivityLogService::log('delete', $siswa, "Menghapus siswa (soft delete): {$siswa->nama} (NIS: {$siswa->nis})");

        DB::transaction(function () use ($siswa) {
            $userId = $siswa->user_id;
            $siswa->delete();
            User::destroy($userId);
        });

        return redirect()->route('admin.siswa.index')->with('success', 'Siswa berhasil dipindahkan ke Data Terhapus!');
    }

    public function restore($id)
    {
        DB::transaction(function () use ($id) {
            $siswa = Siswa::withTrashed()->findOrFail($id);
            $siswa->restore();
            User::withTrashed()->where('id', $siswa->user_id)->restore();

            ActivityLogService::log('restore', $siswa, "Merestore siswa: {$siswa->nama} (NIS: {$siswa->nis})");
        });

        return redirect()->route('admin.trash.index', ['tab' => 'siswa'])->with('success', 'Siswa berhasil direstore!');
    }

    public function forceDelete($id)
    {
        DB::transaction(function () use ($id) {
            $siswa = Siswa::withTrashed()->findOrFail($id);
            $userId = $siswa->user_id;

            ActivityLogService::log('force_delete', $siswa, "Menghapus permanen siswa: {$siswa->nama} (NIS: {$siswa->nis})");

            $siswa->forceDelete();
            User::withTrashed()->where('id', $userId)->forceDelete();
        });

        return redirect()->route('admin.trash.index', ['tab' => 'siswa'])->with('success', 'Siswa berhasil dihapus permanen!');
    }

    /**
     * Reset password siswa ke NISN default.
     */
    public function resetPassword(Siswa $siswa)
    {
        $siswa->user->update([
            'password' => Hash::make($siswa->nisn),
        ]);

        ActivityLogService::log('update', $siswa, "Mereset password siswa: {$siswa->nama} (NIS: {$siswa->nis}) ke NISN default");

        return redirect()->route('admin.siswa.index')->with('success', "Password siswa {$siswa->nama} berhasil direset ke NISN default.");
    }
}
