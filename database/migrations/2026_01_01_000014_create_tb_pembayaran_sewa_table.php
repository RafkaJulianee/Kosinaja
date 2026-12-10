<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembayaran_sewa', function (Blueprint $table) {
            $table->id('id_pembayaran');
            $table->foreignId('id_tagihan')->constrained('tb_tagihan', 'id_tagihan')->cascadeOnDelete();
            $table->foreignId('id_admin_kos')->nullable()->constrained('tb_admin_kos', 'id_admin_kos')->nullOnDelete();
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'disetujui', 'ditolak'])->default('menunggu_verifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pembayaran_sewa');
    }
};
