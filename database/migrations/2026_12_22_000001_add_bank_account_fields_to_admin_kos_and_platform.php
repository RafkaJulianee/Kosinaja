<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_admin_kos', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_admin_kos', 'nama_bank')) {
                $table->string('nama_bank', 60)->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('tb_admin_kos', 'no_rekening')) {
                $table->string('no_rekening', 50)->nullable()->after('nama_bank');
            }
            if (! Schema::hasColumn('tb_admin_kos', 'atas_nama_rekening')) {
                $table->string('atas_nama_rekening', 100)->nullable()->after('no_rekening');
            }
        });

        Schema::table('tb_pengaturan_platform', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_pengaturan_platform', 'nama_bank')) {
                $table->string('nama_bank', 60)->nullable()->after('nomor_dana');
            }
            if (! Schema::hasColumn('tb_pengaturan_platform', 'no_rekening')) {
                $table->string('no_rekening', 50)->nullable()->after('nama_bank');
            }
            if (! Schema::hasColumn('tb_pengaturan_platform', 'atas_nama_rekening')) {
                $table->string('atas_nama_rekening', 100)->nullable()->after('no_rekening');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_admin_kos', function (Blueprint $table) {
            $cols = array_filter(['nama_bank', 'no_rekening', 'atas_nama_rekening'], fn (string $c) => Schema::hasColumn('tb_admin_kos', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('tb_pengaturan_platform', function (Blueprint $table) {
            $cols = array_filter(['nama_bank', 'no_rekening', 'atas_nama_rekening'], fn (string $c) => Schema::hasColumn('tb_pengaturan_platform', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
