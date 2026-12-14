<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_penghuni', function (Blueprint $table) {
            $table->string('jenis_kelamin', 10)->nullable()->after('no_hp');
            $table->string('pekerjaan', 50)->nullable()->after('jenis_kelamin');
            $table->string('instansi', 150)->nullable()->after('pekerjaan');
            $table->string('foto_ktp')->nullable()->after('instansi');
        });

        Schema::table('tb_booking', function (Blueprint $table) {
            $table->unsignedInteger('durasi_bulan')->default(1)->after('tanggal_masuk');
            $table->decimal('total_tagihan', 12, 2)->nullable()->after('durasi_bulan');
            $table->text('catatan')->nullable()->after('total_tagihan');
        });
    }

    public function down(): void
    {
        Schema::table('tb_penghuni', function (Blueprint $table) {
            $table->dropColumn(['jenis_kelamin', 'pekerjaan', 'instansi', 'foto_ktp']);
        });

        Schema::table('tb_booking', function (Blueprint $table) {
            $table->dropColumn(['durasi_bulan', 'total_tagihan', 'catatan']);
        });
    }
};
