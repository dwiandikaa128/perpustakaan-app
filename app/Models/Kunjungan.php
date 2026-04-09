<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kunjungan extends Model
{
    use HasFactory;

    protected $table = 'kunjungan';

    protected $fillable = [
        'siswa_id',
        'tujuan',
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
