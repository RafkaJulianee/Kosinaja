<?php

namespace App\Providers;

use App\Models\PembayaranLangganan;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer('layouts.admin-super', function ($view) {
            $pendingVerificationCount = PembayaranLangganan::where('status', 'menunggu_verifikasi')->count();
            $view->with('pendingVerificationCount', $pendingVerificationCount);
        });
    }
}
