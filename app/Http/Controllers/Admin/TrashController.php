<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Siswa;
use App\Models\Kategori;
use App\Models\Kelas;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class TrashController extends Controller
{
    public function index(Request $request)
    {
        $tab = $request->query('tab', 'buku');
        $perPage = request()->get('per_page', 10);

        $bukus = Buku::onlyTrashed()->with('kategori')->orderByDesc('deleted_at')->paginate($perPage)->withQueryString();
        $siswas = Siswa::onlyTrashed()->with('user')->orderByDesc('deleted_at')->paginate($perPage)->withQueryString();
        $kategoris = Kategori::onlyTrashed()->orderByDesc('deleted_at')->paginate($perPage)->withQueryString();
        $kelasList = Kelas::onlyTrashed()->orderByDesc('deleted_at')->paginate($perPage)->withQueryString();
        $jurusanList = Jurusan::onlyTrashed()->orderByDesc('deleted_at')->paginate($perPage)->withQueryString();

        return view('admin.trash.index', compact(
            'tab',
            'bukus',
            'siswas',
            'kategoris',
            'kelasList',
            'jurusanList'
        ));
    }
}
