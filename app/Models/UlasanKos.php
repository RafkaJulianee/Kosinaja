<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UlasanKos extends Model
{
    use HasFactory;

    protected $table = 'tb_ulasan_kos';

    protected $primaryKey = 'id_ulasan';

    protected $fillable = [
        'id_kos',
        'id_penghuni',
        'rating',
        'komentar',
    ];

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }
}
