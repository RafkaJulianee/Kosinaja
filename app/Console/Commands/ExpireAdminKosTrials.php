<?php

namespace App\Console\Commands;

use App\Models\AdminKos;
use App\Models\AdminSuper;
use App\Models\Notifikasi;
use Illuminate\Console\Command;

class ExpireAdminKosTrials extends Command
{
    protected $signature = 'kosin:expire-trials';

    protected $description = 'Menonaktifkan otomatis akun Admin Kos yang masa uji coba 1 bulannya telah berakhir dan belum berlangganan';

    /** Nonaktifkan otomatis Admin Kos yang masa uji coba 1 bulannya habis dan belum berlangganan. */
    public function handle(): int
    {
        $expiredCount = 0;
        $adminSuper = AdminSuper::first();

        AdminKos::with('langganan')
            ->where('status_akun', 'aktif')
            ->chunkById(100, function ($admins) use (&$expiredCount) {
                foreach ($admins as $adminKos) {
                    if ($adminKos->deactivateIfExpired()) {
                        $expiredCount++;
                    }
                }
            }, 'id_admin_kos');

        $this->info("Selesai. {$expiredCount} akun Admin Kos dinonaktifkan.");

        return self::SUCCESS;
    }
}
