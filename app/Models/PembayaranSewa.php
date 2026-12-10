<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranSewa extends Model
{
    use HasFactory;

    protected $table = 'tb_pembayaran_sewa';

    protected $primaryKey = 'id_pembayaran';

    protected $fillable = [
        'id_tagihan',
        'id_admin_kos',
        'tanggal_pembayaran',
        'jumlah_bayar',
        'bukti_pembayaran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pembayaran' => 'datetime',
            'jumlah_bayar' => 'decimal:2',
        ];
    }

    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class, 'id_tagihan', 'id_tagihan');
    }

    public function adminKos(): BelongsTo
    {
        return $this->belongsTo(AdminKos::class, 'id_admin_kos', 'id_admin_kos');
    }
}
