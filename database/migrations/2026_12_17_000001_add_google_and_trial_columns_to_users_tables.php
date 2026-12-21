<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tb_admin_super', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_admin_super', 'google_id')) {
                $table->string('google_id', 100)->nullable()->unique()->after('email');
            }
        });

        Schema::table('tb_admin_kos', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_admin_kos', 'google_id')) {
                $table->string('google_id', 100)->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('tb_admin_kos', 'avatar')) {
                $table->string('avatar')->nullable()->after('no_hp');
            }
            if (! Schema::hasColumn('tb_admin_kos', 'trial_ends_at')) {
                $table->timestamp('trial_ends_at')->nullable()->after('status_akun');
            }
        });

        Schema::table('tb_penghuni', function (Blueprint $table) {
            if (! Schema::hasColumn('tb_penghuni', 'google_id')) {
                $table->string('google_id', 100)->nullable()->unique()->after('email');
            }
            if (! Schema::hasColumn('tb_penghuni', 'avatar')) {
                $table->string('avatar')->nullable()->after('foto_ktp');
            }
        });
    }

    public function down(): void
    {
        Schema::table('tb_admin_super', function (Blueprint $table) {
            if (Schema::hasColumn('tb_admin_super', 'google_id')) {
                $table->dropColumn('google_id');
            }
        });

        Schema::table('tb_admin_kos', function (Blueprint $table) {
            $cols = array_filter(['google_id', 'avatar', 'trial_ends_at'], fn ($c) => Schema::hasColumn('tb_admin_kos', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });

        Schema::table('tb_penghuni', function (Blueprint $table) {
            $cols = array_filter(['google_id', 'avatar'], fn ($c) => Schema::hasColumn('tb_penghuni', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
    }
};
