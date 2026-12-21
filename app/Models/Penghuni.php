<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Penghuni extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_penghuni';

    protected $primaryKey = 'id_penghuni';

    protected $fillable = [
        'nama',
        'email',
        'google_id',
        'password',
        'no_hp',
        'jenis_kelamin',
        'pekerjaan',
        'instansi',
        'foto_ktp',
        'avatar',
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

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_penghuni', 'id_penghuni');
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_penghuni', 'id_penghuni');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_penghuni', 'id_penghuni');
    }
}
