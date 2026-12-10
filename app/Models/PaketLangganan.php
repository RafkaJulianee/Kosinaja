<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PaketLangganan extends Model
{
    use HasFactory;

    protected $table = 'tb_paket_langganan';

    protected $primaryKey = 'id_paket';

    protected $fillable = [
        'nama_paket',
        'harga',
        'batas_kamar',
        'durasi',
        'fitur',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'batas_kamar' => 'integer',
            'durasi' => 'integer',
        ];
    }

    public function langganan(): HasMany
    {
        return $this->hasMany(Langganan::class, 'id_paket', 'id_paket');
    }
}
