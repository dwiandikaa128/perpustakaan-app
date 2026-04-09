<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom kerusakan buku dan denda kerusakan ke tabel peminjaman.
     */
    public function up(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->string('kerusakan_jenis')->nullable()->after('denda');
            $table->text('kerusakan_deskripsi')->nullable()->after('kerusakan_jenis');
            $table->decimal('denda_kerusakan', 10, 2)->default(0)->after('kerusakan_deskripsi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['kerusakan_jenis', 'kerusakan_deskripsi', 'denda_kerusakan']);
        });
    }
};
