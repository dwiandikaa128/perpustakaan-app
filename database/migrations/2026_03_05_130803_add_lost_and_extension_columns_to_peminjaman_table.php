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
        // Update ENUM using raw statement to avoid Doctrine issues
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'dipinjam', 'dikembalikan', 'ditolak', 'hilang_pending', 'hilang') DEFAULT 'pending'");

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->integer('req_perpanjangan_hari')->nullable()->after('tanggal_batas_kembali');
            $table->enum('status_perpanjangan', ['none', 'pending', 'approved', 'rejected'])->default('none')->after('req_perpanjangan_hari');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['req_perpanjangan_hari', 'status_perpanjangan']);
        });

        // Revert ENUM 
        \Illuminate\Support\Facades\DB::statement("ALTER TABLE peminjaman MODIFY COLUMN status ENUM('pending', 'dipinjam', 'dikembalikan', 'ditolak') DEFAULT 'pending'");
    }
};
