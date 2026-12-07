<?php

namespace App\Providers;

use App\Support\AdminContext;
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
        /*
         * Format rupiah dipakai bersama seluruh halaman supaya angka harga di
         * dashboard, billing, dan laporan selalu konsisten. Dipisah dari view
         * karena nilainya bukan data request, hanya fungsi format.
         */
        View::share('rupiah', fn ($amount) => 'Rp '.number_format((int) $amount, 0, ',', '.'));

        /*
         * Konteks shell admin (operator, node arena, shift) dibagikan ke semua
         * view di area admin supaya sidebar & topbar tidak perlu diisi ulang
         * di tiap halaman.
         */
        View::composer('admin.*', function ($view) {
            $view->with([
                'operator' => AdminContext::operator(request()->user()),
                'node' => AdminContext::node(),
                'shifts' => AdminContext::shifts(),
                'todayHours' => AdminContext::todayHours(),
            ]);
        });
    }
}
