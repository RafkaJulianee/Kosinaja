<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Langganan extends Model
{
    use HasFactory;

    protected $table = 'tb_langganan';

    protected $primaryKey = 'id_langganan';

    protected $fillable = [
        'id_admin_kos',
        'id_paket',
        'tanggal_mulai',
        'tanggal_berakhir',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_berakhir' => 'date',
        ];
    }

    public function adminKos(): BelongsTo
    {
        return $this->belongsTo(AdminKos::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function paket(): BelongsTo
    {
        return $this->belongsTo(PaketLangganan::class, 'id_paket', 'id_paket');
    }

    public function pembayaranLangganan(): HasMany
    {
        return $this->hasMany(PembayaranLangganan::class, 'id_langganan', 'id_langganan');
    }
}
