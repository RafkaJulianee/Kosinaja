<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peraturan extends Model
{
    use HasFactory;

    protected $table = 'tb_peraturan';

    protected $primaryKey = 'id_peraturan';

    protected $fillable = [
        'id_kos',
        'nama_peraturan',
    ];

    public function kos(): BelongsTo
    {
        return $this->belongsTo(Kos::class, 'id_kos', 'id_kos');
    }
}
