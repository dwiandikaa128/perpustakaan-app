<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jurusan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'jurusan';

    protected $fillable = ['nama_jurusan'];

    public function siswa()
    {
        return $this->hasMany(Siswa::class, 'jurusan', 'nama_jurusan');
    }
}
