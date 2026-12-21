<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tb_ulasan_kos')) {
            return;
        }

        Schema::create('tb_ulasan_kos', function (Blueprint $table) {
            $table->id('id_ulasan');
            $table->unsignedBigInteger('id_kos');
            $table->unsignedBigInteger('id_penghuni');
            $table->unsignedTinyInteger('rating');
            $table->text('komentar');
            $table->timestamps();

            $table->unique(['id_kos', 'id_penghuni']);

            $table->foreign('id_kos')
                ->references('id_kos')
                ->on('tb_kos')
                ->cascadeOnDelete();

            $table->foreign('id_penghuni')
                ->references('id_penghuni')
                ->on('tb_penghuni')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_ulasan_kos');
    }
};
