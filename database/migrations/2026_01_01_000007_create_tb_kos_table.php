<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_kos', function (Blueprint $table) {
            $table->id('id_kos');
            $table->foreignId('id_admin_kos')->constrained('tb_admin_kos', 'id_admin_kos')->cascadeOnDelete();
            $table->string('nama_kos', 150);
            $table->text('alamat');
            $table->text('deskripsi')->nullable();
            $table->string('gambar', 255)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_kos');
    }
};
