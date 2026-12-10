<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kontrak_sewa', function (Blueprint $table) {
            $table->id('id_kontrak');
            $table->foreignId('id_booking')->constrained('tb_booking', 'id_booking')->cascadeOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_berakhir');
            $table->decimal('total_harga', 12, 2);
            $table->string('file_kontrak', 255)->nullable();
            $table->enum('status', ['aktif', 'berakhir', 'dibatalkan'])->default('aktif');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kontrak_sewa');
    }
};
