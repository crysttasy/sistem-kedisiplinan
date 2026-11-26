<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaporanPelanggaran extends Model
{
    protected $table = 'laporan_pelanggaran';

    public const MENUNGGU  = 'menunggu_pemeriksaan';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK   = 'ditolak';
    public const DIBATALKAN = 'dibatalkan';

    public const LABEL = [
        self::MENUNGGU   => 'Menunggu Pemeriksaan',
        self::DISETUJUI  => 'Disetujui',
        self::DITOLAK    => 'Ditolak',
        self::DIBATALKAN => 'Dibatalkan',
    ];

    protected $fillable = [
        'user_id', 'peran_pelapor', 'siswa_id', 'riwayat_kelas_siswa_id',
        'jenis_pelanggaran_id', 'waktu_kejadian', 'lokasi', 'kronologi',
        'status', 'waktu_dilaporkan', 'dibatalkan_at', 'alasan_pembatalan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_kejadian'   => 'datetime',
            'waktu_dilaporkan' => 'datetime',
            'dibatalkan_at'    => 'datetime',
        ];
    }

    public function statusLabel(): string
    {
        return self::LABEL[$this->status] ?? $this->status;
    }

    public function bisaDibatalkan(): bool
    {
        return $this->status === self::MENUNGGU;
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_pelanggaran_id');
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(BuktiPelanggaran::class, 'laporan_pelanggaran_id');
    }

    public function riwayatStatus(): HasMany
    {
        return $this->hasMany(RiwayatStatusLaporan::class, 'laporan_pelanggaran_id')
            ->orderBy('waktu_perubahan');
    }
}