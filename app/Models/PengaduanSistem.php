<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PengaduanSistem extends Model
{
    use HasFactory;

    protected $table = 'tb_pengaduan_sistem';

    protected $primaryKey = 'id_pengaduan_sistem';

    protected $fillable = [
        'id_admin_kos',
        'judul',
        'kategori',
        'deskripsi',
        'lampiran',
        'status',
        'tanggapan',
    ];

    public function adminKos(): BelongsTo
    {
        return $this->belongsTo(AdminKos::class, 'id_admin_kos', 'id_admin_kos');
    }
}
