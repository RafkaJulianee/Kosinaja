<?php

use Illuminate\Support\Facades\Route;

// Helper render view dengan proteksi demo frontend & tombol Keluar otomatis (tanpa mengubah file view tim)
$renderDemoView = function (string $viewName, string $roleParam, string $storageKey, array $data = []) {
    $html = view($viewName, $data)->render();

    $guardHead = <<<HTML
<script>
if (!sessionStorage.getItem('{$storageKey}') && !localStorage.getItem('{$storageKey}')) {
    document.documentElement.style.visibility = 'hidden';
    window.location.replace('/login?need_login=1&role={$roleParam}&redirect=' + encodeURIComponent(window.location.pathname + window.location.search));
}
</script>
HTML;

    $logoutScript = <<<HTML
<script>
(function () {
    document.querySelectorAll('aside button, aside a').forEach(function (el) {
        if ((el.textContent || '').trim() === 'Keluar') {
            el.addEventListener('click', function (e) {
                e.preventDefault();
                sessionStorage.removeItem('{$storageKey}');
                localStorage.removeItem('{$storageKey}');
                window.location.replace('/login?logout=1&role={$roleParam}');
            });
        }
    });
})();
</script>
HTML;

    if (str_contains($html, '<head')) {
        $html = preg_replace('/(<head[^>]*>)/i', '$1'.$guardHead, $html, 1);
    } else {
        $html = $guardHead.$html;
    }

    return str_contains($html, '</body>')
        ? str_replace('</body>', $logoutScript.'</body>', $html)
        : $html.$logoutScript;
};

$adminKosDemoView = fn (string $viewName) => fn () => $renderDemoView(
    $viewName,
    'admin_kos',
    'kosinaja_demo_admin_kos'
);

$adminSuperDemoView = fn (string $viewName) => fn () => $renderDemoView(
    $viewName,
    'admin_super',
    'kosinaja_demo_admin_super'
);

// Landing Page, Login & Registrasi Mitra
Route::view('/', 'public.landing')->name('public.landing');
Route::view('/login', 'auth.login')->name('login');

Route::get('/registrasi-mitra', function () {
    $path = resource_path('views/public/registrasi-mitra.blade.php');
    if (is_file($path) && filesize($path) > 0) {
        return view('public.registrasi-mitra');
    }

    return redirect('/#paket-pemilik');
})->name('registrasi-mitra');

// Portal Penghuni
Route::redirect('/penghuni', '/penghuni/beranda');

Route::prefix('penghuni')
    ->name('penghuni.')
    ->group(function () {
        Route::view('/beranda', 'penghuni.beranda')->name('beranda');
        Route::view('/informasi-kamar', 'penghuni.informasi-kamar')->name('informasi-kamar');
        Route::view('/kontrak-sewa', 'penghuni.kontrak-sewa')->name('kontrak-sewa');
        Route::view('/tagihan-sewa', 'penghuni.tagihan-sewa')->name('tagihan-sewa');
        Route::view('/riwayat-pembayaran', 'penghuni.riwayat-pembayaran')->name('riwayat-pembayaran');
        Route::view('/pengaduan', 'penghuni.pengaduan.index')->name('pengaduan');
        Route::view('/notifikasi', 'penghuni.notifikasi')->name('notifikasi');
        Route::view('/profil', 'penghuni.profil')->name('profil');
    });

// Portal Admin Kos (nama route 'admin.*' sesuai view di resources/views/admin-kos)
Route::redirect('/admin-kos', '/admin-kos/dashboard');
Route::redirect('/admin', '/admin-kos/dashboard');

Route::prefix('admin-kos')
    ->name('admin.')
    ->group(function () use ($adminKosDemoView) {
        Route::get('/dashboard', $adminKosDemoView('admin-kos.dashboard'))->name('dashboard');
        Route::get('/profil', $adminKosDemoView('admin-kos.profil'))->name('profil');
        Route::get('/kamar', $adminKosDemoView('admin-kos.kamar.index'))->name('kamar.index');

        Route::get('/booking', $adminKosDemoView('admin-kos.booking.index'))->name('booking.index');
        Route::get('/booking/detail', $adminKosDemoView('admin-kos.booking.show'))->name('booking.show');

        Route::get('/kontrak', $adminKosDemoView('admin-kos.kontrak.index'))->name('kontrak.index');

        Route::get('/tagihan', $adminKosDemoView('admin-kos.tagihan.index'))->name('tagihan.index');
        Route::get('/tagihan/create', $adminKosDemoView('admin-kos.tagihan.create'))->name('tagihan.create');

        Route::get('/pengaduan', $adminKosDemoView('admin-kos.pengaduan.index'))->name('pengaduan.index');
        Route::get('/pengaduan/detail', $adminKosDemoView('admin-kos.pengaduan.show'))->name('pengaduan.show');

        Route::get('/verifikasi-pembayaran', $adminKosDemoView('admin-kos.verifikasi-pembayaran.index'))->name('verifikasi.index');
        Route::get('/verifikasi-pembayaran/detail', $adminKosDemoView('admin-kos.verifikasi-pembayaran.show'))->name('verifikasi.show');

        Route::get('/notifikasi', $adminKosDemoView('admin-kos.notifikasi'))->name('notifikasi');
    });

// Portal Admin Super (nama route 'admin-super.*' sesuai view di resources/views/admin-super)
Route::redirect('/admin-super', '/admin-super/dashboard');

Route::prefix('admin-super')
    ->name('admin-super.')
    ->group(function () use ($adminSuperDemoView, $renderDemoView) {
        Route::get('/dashboard', $adminSuperDemoView('admin-super.dashboard'))->name('dashboard');

        Route::get('/admin-kos', $adminSuperDemoView('admin-super.admin-kos.index'))->name('admin-kos.index');
        Route::get('/admin-kos/{id}', fn (string $id) => $renderDemoView(
            'admin-super.admin-kos.show',
            'admin_super',
            'kosinaja_demo_admin_super',
            ['id' => $id]
        ))->name('admin-kos.show');

        Route::get('/paket-langganan', $adminSuperDemoView('admin-super.paket-langganan.index'))->name('paket-langganan.index');
        Route::get('/paket-langganan/create', $adminSuperDemoView('admin-super.paket-langganan.create'))->name('paket-langganan.create');
        Route::get('/paket-langganan/{id}/edit', fn (string $id) => $renderDemoView(
            'admin-super.paket-langganan.edit',
            'admin_super',
            'kosinaja_demo_admin_super',
            ['id' => $id]
        ))->name('paket-langganan.edit');

        Route::get('/verifikasi-pembayaran', $adminSuperDemoView('admin-super.verifikasi-pembayaran.index'))->name('verifikasi-pembayaran.index');
        Route::get('/verifikasi-pembayaran/{id}', fn (string $id) => $renderDemoView(
            'admin-super.verifikasi-pembayaran.show',
            'admin_super',
            'kosinaja_demo_admin_super',
            ['id' => $id]
        ))->name('verifikasi-pembayaran.show');

        Route::get('/transaksi-langganan', $adminSuperDemoView('admin-super.transaksi-langganan.index'))->name('transaksi-langganan');

        Route::get('/laporan-pendapatan', function () use ($renderDemoView) {
            $path = resource_path('views/admin-super/laporan-pendapatan.blade.php');
            if (is_file($path) && filesize($path) > 0) {
                return $renderDemoView('admin-super.laporan-pendapatan', 'admin_super', 'kosinaja_demo_admin_super');
            }

            return redirect()->route('admin-super.transaksi-langganan');
        })->name('laporan-pendapatan');

        Route::get('/notifikasi', $adminSuperDemoView('admin-super.notifikasi'))->name('notifikasi');
        Route::get('/pengaturan-platform', $adminSuperDemoView('admin-super.pengaturan'))->name('pengaturan-platform');
        Route::get('/pengaturan', $adminSuperDemoView('admin-super.pengaturan'))->name('pengaturan');

        Route::get('/profil', function () use ($renderDemoView) {
            $path = resource_path('views/admin-super/profil.blade.php');
            if (is_file($path) && filesize($path) > 0) {
                return $renderDemoView('admin-super.profil', 'admin_super', 'kosinaja_demo_admin_super');
            }

            return redirect()->route('admin-super.pengaturan-platform');
        })->name('profil');
    });
