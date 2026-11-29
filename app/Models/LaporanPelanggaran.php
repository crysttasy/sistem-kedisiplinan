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

    // Sejak revisi: laporan yang masuk langsung tercatat (DISETUJUI = "Tercatat").
    // MENUNGGU dan DITOLAK dipertahankan hanya agar data lama tetap tampil.
    // DIBATALKAN dipakai Kesiswaan untuk mengoreksi laporan yang keliru.
    public const LABEL = [
        self::MENUNGGU   => 'Menunggu Pemeriksaan',
        self::DISETUJUI  => 'Tercatat',
        self::DITOLAK    => 'Ditolak',
        self::DIBATALKAN => 'Dikoreksi',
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

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function siswa(): BelongsTo
    {
        return $this->belongsTo(Siswa::class, 'siswa_id')->withTrashed();
    }

    public function jenis(): BelongsTo
    {
        return $this->belongsTo(JenisPelanggaran::class, 'jenis_pelanggaran_id')->withTrashed();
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