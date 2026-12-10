<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KontrakSewa extends Model
{
    use HasFactory;

    protected $table = 'tb_kontrak_sewa';

    protected $primaryKey = 'id_kontrak';

    protected $fillable = [
        'id_booking',
        'tanggal_mulai',
        'tanggal_berakhir',
        'total_harga',
        'file_kontrak',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
            'total_harga' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class, 'id_booking', 'id_booking');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_kontrak', 'id_kontrak');
    }

    public function pengaduan(): HasMany
    {
        return $this->hasMany(Pengaduan::class, 'id_kontrak', 'id_kontrak');
    }
}
