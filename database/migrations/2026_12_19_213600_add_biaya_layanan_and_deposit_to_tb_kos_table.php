<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_kos', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_kos', 'biaya_layanan')) {
                $table->unsignedBigInteger('biaya_layanan')->default(25000)->after('link_maps');
            }
            if (! Schema::hasColumn('tb_kos', 'deposit_kamar')) {
                $table->unsignedBigInteger('deposit_kamar')->default(250000)->after('biaya_layanan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_kos', function (Blueprint $table) {
            if (Schema::hasColumn('tb_kos', 'deposit_kamar')) {
                $table->dropColumn('deposit_kamar');
            }
            if (Schema::hasColumn('tb_kos', 'biaya_layanan')) {
                $table->dropColumn('biaya_layanan');
            }
        });
    }
};
