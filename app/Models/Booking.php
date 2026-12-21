<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    protected $table = 'tb_booking';

    protected $primaryKey = 'id_booking';

    protected $fillable = [
        'id_kamar',
        'id_penghuni',
        'tanggal_booking',
        'tanggal_masuk',
        'durasi_bulan',
        'total_tagihan',
        'bukti_pembayaran',
        'metode_pembayaran',
        'status_pembayaran',
        'catatan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_booking' => 'datetime',
            'tanggal_masuk' => 'date',
        ];
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kontrakSewa(): HasOne
    {
        return $this->hasOne(KontrakSewa::class, 'id_booking', 'id_booking');
    }
}
