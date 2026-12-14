<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DurasiSewa extends Model
{
    use HasFactory;

    protected $table = 'tb_durasi_sewa';

    protected $primaryKey = 'id_durasi_sewa';

    protected $fillable = [
        'id_kos',
        'jumlah_bulan',
        'label',
        'diskon_persen',
        'badge',
        'is_favorit',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_bulan' => 'integer',
            'diskon_persen' => 'integer',
            'is_favorit' => 'boolean',
        ];
    }

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }
}
