<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_langganan', function (Blueprint $table) {
            $table->id('id_langganan');
            $table->foreignId('id_admin_kos')->constrained('tb_admin_kos', 'id_admin_kos')->cascadeOnDelete();
            $table->foreignId('id_paket')->constrained('tb_paket_langganan', 'id_paket')->restrictOnDelete();
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_berakhir')->nullable();
            $table->enum('status', ['pending', 'aktif', 'berakhir', 'ditolak'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_langganan');
    }
};
