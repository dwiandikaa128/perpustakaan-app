<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Information;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ==================== ADMIN USER ====================
        $admin = User::updateOrCreate(
            ['email' => 'admin@perpustakaan.com'],
            ['password' => Hash::make('admin123'), 'role' => 'admin']
        );

        $this->command->info('');
        $this->command->info('====================================');
        $this->command->info('  ADMIN LOGIN CREDENTIALS');
        $this->command->info('------------------------------------');
        $this->command->info('  Email    : admin@perpustakaan.com');
        $this->command->info('  Password : admin123');
        $this->command->info('====================================');

        // ==================== SISWA USERS ====================
        $siswaData = [
            ['nama' => 'I Kadek Rizky Pratama', 'nis' => '10001', 'nisn' => '0051234567', 'kelas' => 'X', 'jurusan' => 'RPL'],
            ['nama' => 'Ni Made Ayu Dewi', 'nis' => '10002', 'nisn' => '0051234568', 'kelas' => 'X', 'jurusan' => 'RPL'],
            ['nama' => 'I Wayan Bayu Kresna', 'nis' => '10003', 'nisn' => '0051234569', 'kelas' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'Ni Putu Sari Andini', 'nis' => '10004', 'nisn' => '0051234570', 'kelas' => 'XI', 'jurusan' => 'TKJ'],
            ['nama' => 'I Gede Arya Mahendra', 'nis' => '10005', 'nisn' => '0051234571', 'kelas' => 'XII', 'jurusan' => 'MM'],
        ];

        $this->command->info('');
        $this->command->info('====================================');
        $this->command->info('  SISWA LOGIN CREDENTIALS');
        $this->command->info('------------------------------------');

        foreach ($siswaData as $data) {
            $email = strtolower(str_replace(' ', '', $data['nama'])) . '@siswa.com';
            $user = User::updateOrCreate(
                ['email' => $email],
                ['password' => Hash::make($data['nisn']), 'role' => 'siswa']
            );

            Siswa::updateOrCreate(
                ['nis' => $data['nis']],
                [
                    'user_id' => $user->id,
                    'nama' => $data['nama'],
                    'nisn' => $data['nisn'],
                    'kelas' => $data['kelas'],
                    'jurusan' => $data['jurusan'],
                ]
            );

            $this->command->info("  Nama : {$data['nama']}");
            $this->command->info("  NIS  : {$data['nis']} | NISN: {$data['nisn']}");
            $this->command->info('  ---');
        }
        $this->command->info('  Password = NISN masing-masing');
        $this->command->info('====================================');

        // ==================== KATEGORI ====================
        $kategoris = [
            Kategori::firstOrCreate(['nama_kategori' => 'Pemrograman']),
            Kategori::firstOrCreate(['nama_kategori' => 'Jaringan']),
            Kategori::firstOrCreate(['nama_kategori' => 'Desain Grafis']),
            Kategori::firstOrCreate(['nama_kategori' => 'Sains']),
            Kategori::firstOrCreate(['nama_kategori' => 'Matematika']),
            Kategori::firstOrCreate(['nama_kategori' => 'Bahasa Indonesia']),
            Kategori::firstOrCreate(['nama_kategori' => 'Bahasa Inggris']),
        ];

        // ==================== BUKU ====================
        $bukuData = [
            ['kode_buku' => 'BK001', 'judul' => 'Belajar HTML, CSS & JavaScript', 'penulis' => 'Andi Sunyoto', 'penerbit' => 'Informatika', 'tahun_terbit' => 2023, 'stok' => 5, 'kategori_id' => $kategoris[0]->id],
            ['kode_buku' => 'BK002', 'judul' => 'Pemrograman PHP & MySQL', 'penulis' => 'Lukmanul Hakim', 'penerbit' => 'Informatika', 'tahun_terbit' => 2022, 'stok' => 3, 'kategori_id' => $kategoris[0]->id],
            ['kode_buku' => 'BK003', 'judul' => 'Laravel 11 untuk Pemula', 'penulis' => 'Rahmat Hidayat', 'penerbit' => 'Pustaka Digital', 'tahun_terbit' => 2024, 'stok' => 4, 'kategori_id' => $kategoris[0]->id],
            ['kode_buku' => 'BK004', 'judul' => 'Dasar-Dasar Jaringan Komputer', 'penulis' => 'Iwan Sofana', 'penerbit' => 'Informatika', 'tahun_terbit' => 2021, 'stok' => 6, 'kategori_id' => $kategoris[1]->id],
            ['kode_buku' => 'BK005', 'judul' => 'Administrasi Server Linux', 'penulis' => 'Eko Priyo Utomo', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2023, 'stok' => 2, 'kategori_id' => $kategoris[1]->id],
            ['kode_buku' => 'BK006', 'judul' => 'Desain Grafis dengan CorelDRAW', 'penulis' => 'Hendi Hendratman', 'penerbit' => 'Informatika', 'tahun_terbit' => 2022, 'stok' => 4, 'kategori_id' => $kategoris[2]->id],
            ['kode_buku' => 'BK007', 'judul' => 'Adobe Photoshop untuk Desainer', 'penulis' => 'Jubilee Enterprise', 'penerbit' => 'Elex Media', 'tahun_terbit' => 2023, 'stok' => 3, 'kategori_id' => $kategoris[2]->id],
            ['kode_buku' => 'BK008', 'judul' => 'Fisika Dasar untuk SMK', 'penulis' => 'Marthen Kanginan', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2021, 'stok' => 7, 'kategori_id' => $kategoris[3]->id],
            ['kode_buku' => 'BK009', 'judul' => 'Matematika Informatika', 'penulis' => 'Jong Jeck Siang', 'penerbit' => 'Andi Publisher', 'tahun_terbit' => 2020, 'stok' => 5, 'kategori_id' => $kategoris[4]->id],
            ['kode_buku' => 'BK010', 'judul' => 'Bahasa Indonesia untuk SMK', 'penulis' => 'Suparno', 'penerbit' => 'Erlangga', 'tahun_terbit' => 2022, 'stok' => 8, 'kategori_id' => $kategoris[5]->id],
            ['kode_buku' => 'BK011', 'judul' => 'English for Vocational Students', 'penulis' => 'Eka Mulya Astuti', 'penerbit' => 'Yrama Widya', 'tahun_terbit' => 2023, 'stok' => 4, 'kategori_id' => $kategoris[6]->id],
            ['kode_buku' => 'BK012', 'judul' => 'React.js Modern Web Development', 'penulis' => 'Alex Banks', 'penerbit' => 'Tech Press', 'tahun_terbit' => 2024, 'stok' => 1, 'kategori_id' => $kategoris[0]->id],
        ];

        foreach ($bukuData as $buku) {
            Buku::updateOrCreate(
                ['kode_buku' => $buku['kode_buku']],
                collect($buku)->except('kode_buku')->toArray()
            );
        }

        // ==================== INFORMATION ====================
        Information::updateOrCreate(
            ['key' => 'panduan'],
            ['content' => json_encode([
                'Maksimal peminjaman 3 buku dalam waktu bersamaan',
                'Batas waktu peminjaman adalah 7 hari',
                'Perpanjangan peminjaman dapat dilakukan 1 kali',
                'Buku harus dikembalikan dalam kondisi baik',
                'Kerusakan atau kehilangan buku akan dikenakan denda',
            ])]
        );

        Information::updateOrCreate(
            ['key' => 'denda'],
            ['content' => json_encode([
                'keterlambatan' => 'Rp 20.000 per hari keterlambatan',
                'hilang' => 'Ganti rugi sesuai harga buku + biaya administrasi',
            ])]
        );

        $this->command->info('');
        $this->command->info('✅ Seeding selesai! Data berhasil ditambahkan.');
    }
}
