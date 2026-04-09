<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'siswa_id',
        'buku_id',
        'tanggal_pinjam',
        'tanggal_batas_kembali',
        'tanggal_kembali',
        'req_perpanjangan_hari',
        'status_perpanjangan',
        'status',
        'denda',
        'kerusakan_jenis',
        'kerusakan_deskripsi',
        'kerusakan_foto',
        'denda_kerusakan',
        'status_denda',
        'tanggal_bayar_denda',
        'bukti_pembayaran',
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_batas_kembali' => 'date',
        'tanggal_kembali' => 'date',
        'denda' => 'decimal:2',
        'denda_kerusakan' => 'decimal:2',
        'tanggal_bayar_denda' => 'date',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
