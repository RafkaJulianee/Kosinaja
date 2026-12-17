<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class AdminSuper extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'tb_admin_super';

    protected $primaryKey = 'id_admin_super';

    protected $fillable = [
        'nama',
        'email',
        'google_id',
        'password',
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

    public function pembayaranLangganan(): HasMany
    {
        return $this->hasMany(PembayaranLangganan::class, 'id_admin_super', 'id_admin_super');
    }

    public function notifikasi(): HasMany
    {
        return $this->hasMany(Notifikasi::class, 'id_admin_super', 'id_admin_super');
    }
}
