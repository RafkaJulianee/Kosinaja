<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('tb_admin_kos') && ! Schema::hasColumn('tb_admin_kos', 'qris_image')) {
            Schema::table('tb_admin_kos', function (Blueprint $table) {
                $table->string('qris_image', 255)->nullable()->after('atas_nama_rekening');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('tb_admin_kos') && Schema::hasColumn('tb_admin_kos', 'qris_image')) {
            Schema::table('tb_admin_kos', function (Blueprint $table) {
                $table->dropColumn('qris_image');
            });
        }
    }
};
