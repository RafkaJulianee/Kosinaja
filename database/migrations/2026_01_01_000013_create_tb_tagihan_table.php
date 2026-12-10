<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_tagihan', function (Blueprint $table) {
            $table->id('id_tagihan');
            $table->foreignId('id_kontrak')->constrained('tb_kontrak_sewa', 'id_kontrak')->cascadeOnDelete();
            $table->date('tanggal_tagihan');
            $table->date('tanggal_jatuh_tempo');
            $table->decimal('jumlah_tagihan', 12, 2);
            $table->enum('status', ['belum_bayar', 'menunggu_verifikasi', 'lunas', 'terlambat'])->default('belum_bayar');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_tagihan');
    }
};
