<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Menggunakan raw query karena mengubah ENUM column dengan Doctrine DBAL seringkali bermasalah
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'dipinjam', 'dikembalikan', 'ditolak') DEFAULT 'pending'");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke ENUM awal (risiko data 'pending' & 'ditolak' bisa error jika ada saat rollback)
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('dipinjam', 'dikembalikan') DEFAULT 'dipinjam'");
    }
};
