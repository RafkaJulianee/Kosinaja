<?php

use Illuminate\Support\Facades\Route;

// Helper render view Admin Kos dengan proteksi demo frontend & tombol Keluar otomatis (tanpa ubah file view tim)
$adminKosDemoView = function (string $viewName) {
    return function () use ($viewName) {
        $html = view($viewName)->render();

        $demoScript = <<<'HTML'
<script>
(function () {
    var hasAdminDemo = sessionStorage.getItem('kosinaja_demo_admin_kos') || localStorage.getItem('kosinaja_demo_admin_kos');
    if (!hasAdminDemo) {
        document.documentElement.style.visibility = 'hidden';
        var target = window.location.pathname + window.location.search;
        window.location.replace('/login?need_login=1&role=admin_kos&redirect=' + encodeURIComponent(target));
        return;
    }

    document.querySelectorAll('aside button').forEach(function (btn) {
        if ((btn.textContent || '').trim() === 'Keluar') {
            btn.addEventListener('click', function () {
                sessionStorage.removeItem('kosinaja_demo_admin_kos');
                localStorage.removeItem('kosinaja_demo_admin_kos');
                window.location.replace('/login?logout=1&role=admin_kos');
            });
        }
    });
})();
</script>
HTML;

        if (str_contains($html, '<body')) {
            $guardHead = <<<'HTML'
<script>
if (!sessionStorage.getItem('kosinaja_demo_admin_kos') && !localStorage.getItem('kosinaja_demo_admin_kos')) {
    document.documentElement.style.visibility = 'hidden';
    window.location.replace('/login?need_login=1&role=admin_kos&redirect=' + encodeURIComponent(window.location.pathname + window.location.search));
}
</script>
HTML;
            $html = preg_replace('/(<head[^>]*>)/i', '$1'.$guardHead, $html, 1);
        }

        return str_contains($html, '</body>')
            ? str_replace('</body>', $demoScript.'</body>', $html)
            : $html.$demoScript;
    };
};

// Landing Page & Login
Route::view('/', 'public.landing')->name('public.landing');
Route::view('/login', 'auth.login')->name('login');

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
