<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_booking', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_booking', 'bukti_pembayaran')) {
                $table->string('bukti_pembayaran', 255)->nullable()->after('total_tagihan');
            }
            if (! Schema::hasColumn('tb_booking', 'metode_pembayaran')) {
                $table->string('metode_pembayaran', 50)->nullable()->after('bukti_pembayaran');
            }
            if (! Schema::hasColumn('tb_booking', 'status_pembayaran')) {
                $table->string('status_pembayaran', 30)->default('belum_bayar')->after('metode_pembayaran');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_booking', function (Blueprint $table) {
            $columns = array_filter(
                ['bukti_pembayaran', 'metode_pembayaran', 'status_pembayaran'],
                fn (string $col) => Schema::hasColumn('tb_booking', $col)
            );
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
