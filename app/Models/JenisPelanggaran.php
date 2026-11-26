<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisPelanggaran extends Model
{
    use SoftDeletes;

    protected $table = 'jenis_pelanggaran';

    protected $fillable = [
        'kategori_pelanggaran_id', 'kode_pelanggaran', 'nama_pelanggaran',
        'deskripsi', 'tingkat_pelanggaran', 'status',
    ];
}