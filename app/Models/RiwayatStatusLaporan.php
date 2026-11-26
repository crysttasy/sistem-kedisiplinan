<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatStatusLaporan extends Model
{
    protected $table = 'riwayat_status_laporan';

    protected $fillable = [
        'laporan_pelanggaran_id', 'user_id', 'status_sebelumnya',
        'status_baru', 'keterangan', 'waktu_perubahan',
    ];

    protected function casts(): array
    {
        return ['waktu_perubahan' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}