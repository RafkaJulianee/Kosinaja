<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_booking', function (Blueprint $table) {
            $table->id('id_booking');
            $table->foreignId('id_kamar')->constrained('tb_kamar', 'id_kamar')->cascadeOnDelete();
            $table->foreignId('id_penghuni')->constrained('tb_penghuni', 'id_penghuni')->cascadeOnDelete();
            $table->dateTime('tanggal_booking');
            $table->date('tanggal_masuk');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'dibatalkan'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_booking');
    }
};
