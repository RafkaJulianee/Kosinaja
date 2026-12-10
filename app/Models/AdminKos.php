<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminKos extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_admin_kos';

    protected $primaryKey = 'id_admin_kos';

    protected $fillable = [
        'nama',
        'email',
        'password',
        'no_hp',
        'status_akun',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function kos(): HasMany
    {
        return $this->hasMany(Kos::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function langganan(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function pembayaranSewa(): HasMany
    {
        return $this->hasMany(PembayaranSewa::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_admin_kos', 'id_admin_kos');
    }
}
