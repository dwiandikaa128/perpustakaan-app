<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kategori;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $kategoris = Kategori::withCount('buku')
            ->when($search, fn($q) => $q->where('nama_kategori', 'like', "%{$search}%"))
            ->orderBy('nama_kategori');

        $perPage = request()->get('per_page', 10);
        $kategoris = $kategoris->paginate($perPage)->withQueryString();

        return view('admin.kategori.index', compact('kategoris', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori|max:255',
        ]);

        $kategori = Kategori::create($request->only('nama_kategori'));

        ActivityLogService::log('create', $kategori, "Menambahkan kategori baru: {$kategori->nama_kategori}");

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, Kategori $kategori)
    {
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $kategori->id . '|max:255',
        ]);

        $old = $kategori->nama_kategori;
        $kategori->update($request->only('nama_kategori'));

        ActivityLogService::log('update', $kategori, "Mengubah kategori: {$old} → {$kategori->nama_kategori}", ['nama_kategori' => $old], ['nama_kategori' => $kategori->nama_kategori]);

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(Kategori $kategori)
    {
        if ($kategori->buku()->count() > 0) {
            return redirect()->route('admin.kategori.index')->with('error', 'Kategori tidak bisa dihapus karena masih memiliki buku.');
        }

        ActivityLogService::log('delete', $kategori, "Menghapus kategori (soft delete): {$kategori->nama_kategori}");
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Kategori berhasil dipindahkan ke Data Terhapus!');
    }

    public function restore($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        $kategori->restore();
        ActivityLogService::log('restore', $kategori, "Merestore kategori: {$kategori->nama_kategori}");

        return redirect()->route('admin.trash.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil direstore!');
    }

    public function forceDelete($id)
    {
        $kategori = Kategori::onlyTrashed()->findOrFail($id);
        ActivityLogService::log('force_delete', $kategori, "Menghapus permanen kategori: {$kategori->nama_kategori}");
        $kategori->forceDelete();

        return redirect()->route('admin.trash.index', ['tab' => 'kategori'])->with('success', 'Kategori berhasil dihapus permanen!');
    }
}
