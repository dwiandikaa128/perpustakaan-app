<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class KelasJurusanController extends Controller
{
    public function index()
    {
        $kelasList = Kelas::withCount('siswa')->orderBy('nama_kelas')->get();
        $jurusanList = Jurusan::withCount('siswa')->orderBy('nama_jurusan')->get();

        return view('admin.kelas-jurusan.index', compact('kelasList', 'jurusanList'));
    }

    // === KELAS ===
    public function storeKelas(Request $request)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas|max:50',
        ]);

        Kelas::create($request->only('nama_kelas'));

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Kelas berhasil ditambahkan!');
    }

    public function updateKelas(Request $request, Kelas $kela)
    {
        $request->validate([
            'nama_kelas' => 'required|unique:kelas,nama_kelas,' . $kela->id . '|max:50',
        ]);

        // Update juga data siswa yang memakai nama kelas lama
        $oldName = $kela->nama_kelas;
        $kela->update($request->only('nama_kelas'));

        if ($oldName !== $request->nama_kelas) {
            \App\Models\Siswa::where('kelas', $oldName)->update(['kelas' => $request->nama_kelas]);
        }

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Kelas berhasil diperbarui!');
    }

    public function destroyKelas(Kelas $kela)
    {
        if ($kela->siswa()->count() > 0) {
            return redirect()->route('admin.kelas-jurusan.index')->with('error', 'Kelas tidak bisa dihapus karena masih digunakan oleh siswa.');
        }

        $kela->delete();

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Kelas berhasil dipindahkan ke Data Terhapus!');
    }

    public function restoreKelas($id)
    {
        $kela = Kelas::onlyTrashed()->findOrFail($id);
        $kela->restore();

        return redirect()->route('admin.trash.index', ['tab' => 'kelas'])->with('success', 'Kelas berhasil direstore!');
    }

    public function forceDeleteKelas($id)
    {
        $kela = Kelas::onlyTrashed()->findOrFail($id);
        $kela->forceDelete();

        return redirect()->route('admin.trash.index', ['tab' => 'kelas'])->with('success', 'Kelas berhasil dihapus permanen!');
    }

    // === JURUSAN ===
    public function storeJurusan(Request $request)
    {
        $request->validate([
            'nama_jurusan' => 'required|unique:jurusan,nama_jurusan|max:100',
        ]);

        Jurusan::create($request->only('nama_jurusan'));

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Jurusan berhasil ditambahkan!');
    }

    public function updateJurusan(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required|unique:jurusan,nama_jurusan,' . $jurusan->id . '|max:100',
        ]);

        $oldName = $jurusan->nama_jurusan;
        $jurusan->update($request->only('nama_jurusan'));

        if ($oldName !== $request->nama_jurusan) {
            \App\Models\Siswa::where('jurusan', $oldName)->update(['jurusan' => $request->nama_jurusan]);
        }

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Jurusan berhasil diperbarui!');
    }

    public function destroyJurusan(Jurusan $jurusan)
    {
        if ($jurusan->siswa()->count() > 0) {
            return redirect()->route('admin.kelas-jurusan.index')->with('error', 'Jurusan tidak bisa dihapus karena masih digunakan oleh siswa.');
        }

        $jurusan->delete();

        return redirect()->route('admin.kelas-jurusan.index')->with('success', 'Jurusan berhasil dipindahkan ke Data Terhapus!');
    }

    public function restoreJurusan($id)
    {
        $jurusan = Jurusan::onlyTrashed()->findOrFail($id);
        $jurusan->restore();

        return redirect()->route('admin.trash.index', ['tab' => 'jurusan'])->with('success', 'Jurusan berhasil direstore!');
    }

    public function forceDeleteJurusan($id)
    {
        $jurusan = Jurusan::onlyTrashed()->findOrFail($id);
        $jurusan->forceDelete();

        return redirect()->route('admin.trash.index', ['tab' => 'jurusan'])->with('success', 'Jurusan berhasil dihapus permanen!');
    }
}
