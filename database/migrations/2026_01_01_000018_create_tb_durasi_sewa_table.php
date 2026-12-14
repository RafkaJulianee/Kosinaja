<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tb_durasi_sewa', function (Blueprint $table) {
            $table->id('id_durasi_sewa');
            $table->foreignId('id_kos')
                ->constrained('tb_kos', 'id_kos')
                ->cascadeOnDelete();
            $table->unsignedInteger('jumlah_bulan');
            $table->string('label', 50);
            $table->unsignedTinyInteger('diskon_persen')->default(0);
            $table->string('badge', 50)->nullable();
            $table->boolean('is_favorit')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_durasi_sewa');
    }
};
