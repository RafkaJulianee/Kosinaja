<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kamar', function (Blueprint $table) {
            $table->id('id_kamar');
            $table->foreignId('id_kos')->constrained('tb_kos', 'id_kos')->cascadeOnDelete();
            $table->string('nama_kamar', 100);
            $table->decimal('harga', 12, 2);
            $table->integer('kapasitas')->default(1);
            $table->enum('status', ['tersedia', 'terisi', 'perbaikan'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kamar');
    }
};
