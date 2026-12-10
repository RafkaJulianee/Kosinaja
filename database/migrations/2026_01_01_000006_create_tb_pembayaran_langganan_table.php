<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pembayaran_langganan', function (Blueprint $table) {
            $table->id('id_pembayaran_langganan');
            $table->foreignId('id_langganan')->constrained('tb_langganan', 'id_langganan')->cascadeOnDelete();
            $table->foreignId('id_admin_super')->nullable()->constrained('tb_admin_super', 'id_admin_super')->nullOnDelete();
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('jumlah_bayar', 12, 2);
            $table->string('bukti_pembayaran', 255)->nullable();
            $table->enum('status', ['menunggu_verifikasi', 'disetujui', 'ditolak'])->default('menunggu_verifikasi');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pembayaran_langganan');
    }
};
