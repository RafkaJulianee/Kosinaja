<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_fasilitas', function (Blueprint $table) {
            $table->id('id_fasilitas');
            $table->foreignId('id_kos')->constrained('tb_kos', 'id_kos')->cascadeOnDelete();
            $table->string('nama_fasilitas', 100);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_fasilitas');
    }
};
