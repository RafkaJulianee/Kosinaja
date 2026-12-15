<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengaturanPembayaran extends Model
{
    use HasFactory;

    protected $table = 'tb_pengaturan_pembayaran';

    protected $fillable = [
        'nama_metode',
        'nomor_rekening',
        'atas_nama',
        'gambar_qris',
    ];
}
