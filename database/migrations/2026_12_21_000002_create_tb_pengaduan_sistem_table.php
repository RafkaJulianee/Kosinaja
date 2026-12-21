<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tb_pengaduan_sistem')) {
            return;
        }

        Schema::create('tb_pengaduan_sistem', function (Blueprint $table) {
            $table->id('id_pengaduan_sistem');
            $table->unsignedBigInteger('id_admin_kos');
            $table->string('judul', 150);
            $table->string('kategori', 50)->nullable()->default('Bug / Error Website');
            $table->text('deskripsi');
            $table->string('lampiran', 255)->nullable();
            $table->string('status', 30)->default('menunggu');
            $table->text('tanggapan')->nullable();
            $table->timestamps();

            $table->foreign('id_admin_kos')
                ->references('id_admin_kos')
                ->on('tb_admin_kos')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_pengaduan_sistem');
    }
};
