<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_pengaturan_platform', function (Blueprint $table) {
            $table->id();
            $table->string('nama_platform', 150)->default('Kosin Aja — Sistem Manajemen Kos Digital');
            $table->string('wa_platform', 30)->nullable();
            $table->string('email_platform', 100)->nullable();
            $table->string('pesan_instruksi', 250)->nullable();
            $table->string('merchant_qris', 120)->default('Kosin Aja Official');
            $table->string('nomor_dana', 50)->nullable();
            $table->string('qris_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengaturan_platform');
    }
};
