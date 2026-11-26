<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Guru extends Model
{
    use SoftDeletes;

    protected $table = 'guru';

    protected $fillable = [
        'nip',
        'nama_guru',
        'gelar_depan',
        'gelar_belakang',
        'jenis_kelamin',
        'nomor_telepon',
        'email',
        'alamat',
        'user_id',
        'status',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function penugasanWaliKelas(): HasMany
    {
        return $this->hasMany(PenugasanWaliKelas::class);
    }

    public function anggotaPiket(): HasMany
    {
        return $this->hasMany(DetailPiketGuru::class);
    }

    public function siswa(): HasOne
    {
        return $this->hasOne(Siswa::class);
    }

    public function guru(): HasOne
    {
        return $this->hasOne(Guru::class);
    }
}
