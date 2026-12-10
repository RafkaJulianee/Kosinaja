<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'tb_pengaduan';

    protected $primaryKey = 'id_pengaduan';

    protected $fillable = [
        'id_penghuni',
        'id_kontrak',
        'judul',
        'deskripsi',
        'gambar',
        'tanggal_pengaduan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengaduan' => 'datetime',
        ];
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kontrakSewa(): BelongsTo
    {
        return $this->belongsTo(KontrakSewa::class, 'id_kontrak', 'id_kontrak');
    }
}
