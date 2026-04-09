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
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->enum('status_denda', ['belum_dibayar', 'lunas'])->default('belum_dibayar')->after('denda');
            $table->date('tanggal_bayar_denda')->nullable()->after('status_denda');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn(['status_denda', 'tanggal_bayar_denda']);
        });
    }
};
