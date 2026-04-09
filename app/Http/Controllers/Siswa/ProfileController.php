<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfileController extends Controller
{
    // Mengembalikan view halaman profil siswa dengan membawa data siswa login saat ini
    public function index()
    {
        // Mengambil data relasi siswa dari user yang login (berkat fungsi auth)
        $siswa = auth()->user()->siswa;
        return view('siswa.profile', compact('siswa'));
    }

    // Method untuk menangani perubahan profil siswa (nama, nis, nisn, atau foto)
    public function update(Request $request)
    {
        $siswa = auth()->user()->siswa;

        // Validasi masukan form. String wajib ada, unik. Pengecualian unik jika sama dengan data dia yang sekarang
        $request->validate([
            'nama' => 'required|string|max:50',
            'nis' => ['required', 'digits:4', Rule::unique('siswa', 'nis')->ignore($siswa->id)],
            'nisn' => ['required', 'string', 'max:255', Rule::unique('siswa', 'nisn')->ignore($siswa->id)],
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
            'telegram_id' => 'nullable|string|max:50',
        ]);

        // Mengumpulkan parameter
        $data = $request->only(['nama', 'nis', 'nisn', 'telegram_id']);

        // Jika form mengirimkan foto baru
        if ($request->hasFile('photo')) {
            // Hapus file foto lama di public storage agar tidak menumpuk
            if ($siswa->photo) {
                Storage::disk('public')->delete($siswa->photo);
            }
            // Simpan file baru ke public/photos
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        // Menyimpan data profile ke tabel siswa
        $siswa->update($data);

        // Jika NISN (Password user) siswa diubah...
        if ($siswa->wasChanged('nisn')) {
            // Maka password user juga harus di update dengan hasil hash yang baru
            auth()->user()->update([
                'password' => Hash::make($request->nisn)
            ]);
        }

        // Kembali ke rute profil dengan session pemberitahuan berhasil
        return redirect()->route('siswa.profile.index')->with('success', 'Profil berhasil diperbarui.');
    }
}
