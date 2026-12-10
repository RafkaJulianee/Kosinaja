<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');
            $table->foreignId('id_penghuni')->constrained('tb_penghuni', 'id_penghuni')->cascadeOnDelete();
            $table->foreignId('id_kontrak')->constrained('tb_kontrak_sewa', 'id_kontrak')->cascadeOnDelete();
            $table->string('judul', 150);
            $table->text('deskripsi');
            $table->string('gambar', 255)->nullable();
            $table->dateTime('tanggal_pengaduan');
            $table->enum('status', ['menunggu_penanganan', 'diproses', 'selesai', 'ditolak'])->default('menunggu_penanganan');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengaduan');
    }
};
