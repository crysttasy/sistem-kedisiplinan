<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const DASHBOARD_ROUTES = [
        'Admin'                => 'dashboard.admin',
        'Guru Piket/Kesiswaan' => 'dashboard.kesiswaan',
        'Wali Kelas'           => 'dashboard.wali-kelas',
        'Guru Mata Pelajaran'  => 'dashboard.guru-mapel',
        'OSIS'                 => 'dashboard.osis',
    ];

    protected $fillable = [
        'username',
        'name',
        'email',
        'password',
        'status',
        'last_login_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'user_roles',
            'user_id',
            'role_id'
        )->withTimestamps();
    }

    public function roleNames(): Collection
    {
        return $this->loadMissing('roles')->roles->pluck('nama_role');
    }

    public function hasRole(string $role): bool
    {
        return $this->roleNames()->contains($role);
    }

    public function hasAnyRole(array $roles): bool
    {
        return $this->roleNames()->intersect($roles)->isNotEmpty();
    }

    public function isActive(): bool
    {
        return $this->status === 'aktif';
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