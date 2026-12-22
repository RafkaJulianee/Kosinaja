<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengaturanPlatform extends Model
{
    protected $table = 'tb_pengaturan_platform';

    protected $fillable = [
        'nama_platform',
        'wa_platform',
        'email_platform',
        'pesan_instruksi',
        'merchant_qris',
        'nomor_dana',
        'nama_bank',
        'no_rekening',
        'atas_nama_rekening',
        'qris_image',
    ];

    public static function current(): self
    {
        return static::firstOrCreate(
            ['id' => 1],
            [
                'nama_platform' => 'Kosin Aja — Sistem Manajemen Kos Digital',
                'wa_platform' => '0812-9876-5432',
                'email_platform' => 'admin@kosinaja.id',
                'pesan_instruksi' => 'Silakan lakukan pembayaran melalui QRIS DANA resmi Kosin Aja dan unggah bukti transfer untuk verifikasi admin.',
                'merchant_qris' => 'Kosin Aja Official',
                'nomor_dana' => '0812-9876-5432',
            ]
        );
    }
}
