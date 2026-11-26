<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IdentitasSekolah extends Model
{
    protected $table = 'identitas_sekolah';

    protected $fillable = [
        'nama_sekolah',
        'npsn',
        'alamat',
        'nomor_telepon',
        'email',
        'website',
        'logo',
        'status',
    ];
}
