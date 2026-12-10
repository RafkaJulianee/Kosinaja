<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'tb_notifikasi';

    protected $primaryKey = 'id_notifikasi';

    protected $fillable = [
        'id_admin_super',
        'id_admin_kos',
        'id_penghuni',
        'judul',
        'pesan',
        'tanggal',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
        ];
    }

    public function adminSuper(): BelongsTo
    {
        return $this->belongsTo(AdminSuper::class, 'id_admin_super', 'id_admin_super');
    }

    public function adminKos(): BelongsTo
    {
        return $this->belongsTo(AdminKos::class, 'id_admin_kos', 'id_admin_kos');
    }

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }
}
