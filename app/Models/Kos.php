<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kos extends Model
{
    use HasFactory;

    protected $table = 'tb_kos';

    protected $primaryKey = 'id_kos';

    protected $fillable = [
        'id_admin_kos',
        'nama_kos',
        'alamat',
        'deskripsi',
        'gambar',
        'latitude',
        'longitude',
        'link_maps',
        'biaya_layanan',
        'deposit_kamar',
    ];

    public function adminKos(): BelongsTo
    {
        return $this->belongsTo(AdminKos::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function kamar(): HasMany
    {
        return $this->hasMany(Kamar::class, 'id_kos', 'id_kos');
    }

    public function fasilitas(): HasMany
    {
        return $this->hasMany(Fasilitas::class, 'id_kos', 'id_kos');
    }

    public function peraturan(): HasMany
    {
        return $this->hasMany(Peraturan::class, 'id_kos', 'id_kos');
    }

    public function durasiSewa(): HasMany
    {
        return $this->hasMany(DurasiSewa::class, 'id_kos', 'id_kos')->orderBy('jumlah_bulan');
    }

    public function ulasan(): HasMany
    {
        return $this->hasMany(UlasanKos::class, 'id_kos', 'id_kos')->latest();
    }
}
