<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Method ini otomatis dipanggil saat menjalankan fungsi `php artisan migrate` di terminal CLI
     */
    public function up(): void
    {
        // Kumpulan array list dari semua data tabel tabel master yang ada
        $tables = ['buku', 'siswa', 'users', 'kategoris', 'kelas', 'jurusan'];
        
        // Looping (perulangan) untuk tiap nama table
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) {
                // Menambahkan kolom / atribut baru `deleted_at` berstruktur null pada tabel ini di DB.
                // Jika deleted_at memiliki isi nilai Date (bukan Null), Eloquent otomatis akan me-Filter data tabel itu tak terlihat karena dia mengiranya telah terhapus di aplikasi.
                $table_blueprint->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     * Dipanggil pada saat pembalikkan migrasi (Misal `php artisan migrate:rollback`)
     */
    public function down(): void
    {
        // Nama data tablenya yg terpengaruh
        $tables = ['buku', 'siswa', 'users', 'kategoris', 'kelas', 'jurusan'];
        
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table_blueprint) {
                // Menghapus komponen field struktural deleted_at dari migrasi database ini selamanya secara permanent
                $table_blueprint->dropSoftDeletes();
            });
        }
    }
};
