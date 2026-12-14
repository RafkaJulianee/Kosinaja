<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    use HasFactory;

    protected $table = 'tb_kamar';

    protected $primaryKey = 'id_kamar';

    protected $fillable = [
        'id_kos',
        'nama_kamar',
        'harga',
        'kapasitas',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'kapasitas' => 'integer',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }

    public function booking(): HasMany
    {
        return $this->hasMany(Booking::class, 'id_kamar', 'id_kamar');
    }

    public function fotoKamar(): HasMany
    {
        return $this->hasMany(FotoKamar::class, 'id_kamar', 'id_kamar')->orderBy('urutan');
    }
}
