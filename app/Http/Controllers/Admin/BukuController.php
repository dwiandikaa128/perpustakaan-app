<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Kategori;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // Method untuk menampilkan daftar buku di halaman admin
    public function index(Request $request)
    {
        // Parameter pencarian opsional yang ada di query url
        $search = $request->query('search');

        // Eloquent untuk mengambil data buku beserta tabel kategori yg berkaitan
        $bukus = Buku::with('kategori')
            // Menyaring berdasarkan kata kunci pencarian (judul, kode, penulis)
            ->when($search, function ($q) use ($search) {
                $q->where('judul', 'like', "%{$search}%")
                    ->orWhere('kode_buku', 'like', "%{$search}%")
                    ->orWhere('penulis', 'like', "%{$search}%");
            })
            // Urutkan data berdasarkan record paling baru di atas
            ->orderByDesc('created_at');

        $perPage = request()->get('per_page', 10);
        $bukus = $bukus->paginate($perPage)->withQueryString();

        // Mengambil seluruh data nama kategori, lalu kirim datanya ke view
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        return view('admin.buku.index', compact('bukus', 'kategoris', 'search'));
    }

    // Method untuk mengatur logic penyimpanan pembuatan buku baru dari request form
    public function store(Request $request)
    {
        // Validasi request wajib harus ada, format kode buku harus blm didaftarkan dll
        $request->validate([
            'kode_buku' => 'required|string|min:10|max:15|unique:buku,kode_buku',
            'judul' => 'required|max:255',
            'penulis' => 'required|max:255',
            'penerbit' => 'required|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Tampung dalam array request selain field tipe image (gambar)
        $data = $request->except('image');

        // Logic check khusus bilamana user mengupload cover image foto
        if ($request->hasFile('image')) {
            // Tempatkan / Upload isinya ke public storage di dalam folder 'books'
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        // Memasukkan array gabungan tersebut sebagai 1 row baru tabel di database
        $buku = Buku::create($data);

        ActivityLogService::log('create', $buku, "Menambahkan buku baru: {$buku->judul} (ISBN: {$buku->kode_buku})");

        // Arahkan pulang halaman dg pesan peringatan Success
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    // Method Update untuk merubah/menyunting data buku spesifik yang sudah ada
    public function update(Request $request, Buku $buku)
    {
        // Sama dengan store() hanya perbedaannya rule Unique memperbolehkan kode_buku lama di input sama
        $request->validate([
            'kode_buku' => 'required|string|min:10|max:15|unique:buku,kode_buku,' . $buku->id,
            'judul' => 'required|max:255',
            'penulis' => 'required|max:255',
            'penerbit' => 'required|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'stok' => 'required|integer|min:0',
            'kategori_id' => 'nullable|exists:kategoris,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('image');

        // Jika mengupload cover buku baru untuk menindih foto / gambar yg lama
        if ($request->hasFile('image')) {
            // Apabila record sudah mempunyai data path imagenya...
            if ($buku->image) {
                // ...maka singkirkan / hapus dari ruang disk server supaya tidak sampah / full memory
                Storage::disk('public')->delete($buku->image);
            }
            // Simpan gantinya
            $data['image'] = $request->file('image')->store('books', 'public');
        }

        // Terapkan Data tersebut menggunakan eloquents
        $oldValues = $buku->only('judul', 'kode_buku', 'penulis', 'stok');
        $buku->update($data);

        ActivityLogService::log('update', $buku, "Mengubah data buku: {$buku->judul}", $oldValues, $buku->only('judul', 'kode_buku', 'penulis', 'stok'));

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diperbarui!');
    }

    // Method untuk mensimulasi hapus (Soft delete/Buang ke tong sampah)
    public function destroy(Buku $buku)
    {
        // Pastikan tidak ada anggota / transaksi yang sedang meminjam buku ini secara gantung
        $activeLoan = $buku->peminjaman()->where('status', 'dipinjam')->exists();
        if ($activeLoan) {
            return redirect()->route('admin.buku.index')->with('error', 'Buku tidak bisa dihapus karena sedang dipinjam.');
        }

        ActivityLogService::log('delete', $buku, "Menghapus buku (soft delete): {$buku->judul} (ISBN: {$buku->kode_buku})");

        // Soft delete - sembunyikan record dari database (beri tanggal di field deleted_at) biarkan image tetap tersimpan file asli
        $buku->delete();

        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil dipindahkan ke Data Terhapus!');
    }

    // Method untuk menarik kembali database / record yg tersembunyi tersebut untuk hidup kembali
    public function restore($id)
    {
        // Find / Cari buku di list tong sampah dengan bantuan ->onlyTrashed()
        $buku = Buku::onlyTrashed()->findOrFail($id);
        // Hapus penanda delete/tangga delete di record ini
        $buku->restore();

        ActivityLogService::log('restore', $buku, "Merestore buku: {$buku->judul}");

        // Lalu kembali ke Trash View lagi
        return redirect()->route('admin.trash.index', ['tab' => 'buku'])->with('success', 'Buku berhasil direstore!');
    }

    // Method Hard Delete / Eksekusi penghapusan musnah sejati tanpa pemulihan
    public function forceDelete($id)
    {
        // Cari mana ID korbannya
        $buku = Buku::onlyTrashed()->findOrFail($id);

        // Sapu bersih seluruh file image pada folder public apabila terdapat relasinya
        if ($buku->image) {
            Storage::disk('public')->delete($buku->image);
        }

        ActivityLogService::log('force_delete', $buku, "Menghapus permanen buku: {$buku->judul} (ISBN: {$buku->kode_buku})");

        // Hapus paksa memori record DB nya selamanya
        $buku->forceDelete();

        return redirect()->route('admin.trash.index', ['tab' => 'buku'])->with('success', 'Buku berhasil dihapus permanen!');
    }

    /**
     * AJAX check if book title already exists
     */
    public function checkDuplicate(Request $request)
    {
        $judul = $request->query('judul');
        $excludeId = $request->query('exclude_id');

        if (!$judul) {
            return response()->json(['exists' => false]);
        }

        $query = Buku::where('judul', $judul);
        
        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        $exists = $query->exists();

        return response()->json(['exists' => $exists]);
    }
}
