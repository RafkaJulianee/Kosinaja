<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PembayaranLangganan extends Model
{
    use HasFactory;

    protected $table = 'tb_pembayaran_langganan';

    protected $primaryKey = 'id_pembayaran_langganan';

    protected $fillable = [
        'id_langganan',
        'id_admin_super',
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

    public function langganan(): BelongsTo
    {
        return $this->belongsTo(Langganan::class, 'id_langganan', 'id_langganan');
    }

    public function adminSuper(): BelongsTo
    {
        return $this->belongsTo(AdminSuper::class, 'id_admin_super', 'id_admin_super');
    }
}
