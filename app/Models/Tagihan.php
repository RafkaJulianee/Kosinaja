<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tagihan extends Model
{
    use HasFactory;

    protected $table = 'tb_tagihan';

    protected $primaryKey = 'id_tagihan';

    protected $fillable = [
        'id_kontrak',
        'tanggal_tagihan',
        'tanggal_jatuh_tempo',
        'jumlah_tagihan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_tagihan' => 'date',
            'tanggal_jatuh_tempo' => 'date',
            'jumlah_tagihan' => 'decimal:2',
        ];
    }

    public function kontrakSewa(): BelongsTo
    {
        return $this->belongsTo(KontrakSewa::class, 'id_kontrak', 'id_kontrak');
    }

    public function pembayaranSewa(): HasMany
    {
        return $this->hasMany(PembayaranSewa::class, 'id_tagihan', 'id_tagihan');
    }
}
