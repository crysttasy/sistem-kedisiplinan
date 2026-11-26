<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiPelanggaran extends Model
{
    protected $table = 'bukti_pelanggaran';

    protected $fillable = [
        'laporan_pelanggaran_id', 'nama_file', 'path_file', 'jenis_file', 'ukuran_file',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanPelanggaran::class, 'laporan_pelanggaran_id');
    }
}