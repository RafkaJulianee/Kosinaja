<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kos', function (Blueprint $table) {
            $table->decimal('latitude', 10, 7)->nullable()->after('gambar');
            $table->decimal('longitude', 10, 7)->nullable()->after('latitude');
            $table->text('link_maps')->nullable()->after('longitude');
        });

        Schema::create('tb_foto_kamar', function (Blueprint $table) {
            $table->id('id_foto_kamar');
            $table->foreignId('id_kamar')
                ->constrained('tb_kamar', 'id_kamar')
                ->cascadeOnDelete();
            $table->string('path_foto');
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tb_foto_kamar');

        Schema::table('tb_kos', function (Blueprint $table) {
            $table->dropColumn(['latitude', 'longitude', 'link_maps']);
        });
    }
};
