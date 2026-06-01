<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $fillable = [
        'nim',
        'nama',
        'jenis_kelamin',
        'jurusan',
        'semester',
        'alamat',
        'nomor_telepon',
        'status',
    ];
}
