<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Fasilitas extends Model
{
    use HasFactory;

    protected $table = 'tb_fasilitas';

    protected $primaryKey = 'id_fasilitas';

    protected $fillable = [
        'id_kos',
        'nama_fasilitas',
    ];

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }
}
