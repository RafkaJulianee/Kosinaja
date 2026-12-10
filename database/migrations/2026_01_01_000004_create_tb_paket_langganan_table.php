<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_paket_langganan', function (Blueprint $table) {
            $table->id('id_paket');
            $table->string('nama_paket', 100);
            $table->decimal('harga', 12, 2);
            $table->integer('batas_kamar');
            $table->integer('durasi');
            $table->text('fitur')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_paket_langganan');
    }
};
