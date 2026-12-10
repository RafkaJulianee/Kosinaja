<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_notifikasi', function (Blueprint $table) {
            $table->id('id_notifikasi');
            $table->foreignId('id_admin_super')->nullable()->constrained('tb_admin_super', 'id_admin_super')->nullOnDelete();
            $table->foreignId('id_admin_kos')->nullable()->constrained('tb_admin_kos', 'id_admin_kos')->nullOnDelete();
            $table->foreignId('id_penghuni')->nullable()->constrained('tb_penghuni', 'id_penghuni')->nullOnDelete();
            $table->string('judul', 150);
            $table->text('pesan');
            $table->dateTime('tanggal');
            $table->enum('status', ['belum_dibaca', 'dibaca'])->default('belum_dibaca');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_notifikasi');
    }
};
