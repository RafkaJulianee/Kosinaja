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
            ->chunkById(100, function ($admins) use (&$expiredCount, $adminSuper) {
                foreach ($admins as $adminKos) {
                    if ($adminKos->isTrialExpiredWithoutSubscription()) {
                        $adminKos->update(['status_akun' => 'nonaktif']);
                        $expiredCount++;

                        Notifikasi::create([
                            'id_admin_kos' => $adminKos->id_admin_kos,
                            'judul' => 'Masa Uji Coba 1 Bulan Berakhir',
                            'pesan' => 'Akun Anda dinonaktifkan sementara karena masa uji coba gratis 1 bulan telah berakhir dan belum berlangganan.',
                            'tanggal' => now(),
                            'status' => 'belum_dibaca',
                        ]);

                        if ($adminSuper) {
                            Notifikasi::create([
                                'id_admin_super' => $adminSuper->id_admin_super,
                                'id_admin_kos' => $adminKos->id_admin_kos,
                                'judul' => 'Mitra Dinonaktifkan Otomatis',
                                'pesan' => "Akun {$adminKos->nama} dinonaktifkan otomatis karena masa uji coba 1 bulan telah berakhir tanpa langganan.",
                                'tanggal' => now(),
                                'status' => 'belum_dibaca',
                            ]);
                        }
                    }
                }
            }, 'id_admin_kos');

        $this->info("Selesai. {$expiredCount} akun Admin Kos dinonaktifkan.");

        return self::SUCCESS;
    }
}
