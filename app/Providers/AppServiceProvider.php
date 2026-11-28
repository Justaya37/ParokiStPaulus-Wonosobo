<?php

namespace App\Providers;

use App\Models\ProfilParoki;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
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
        Paginator::defaultView('vendor.pagination.paroki');

        View::composer('*', function ($view) {
            static $profil = null;
            if ($profil === null) {
                try {
                    if (Schema::hasTable('profil_paroki')) {
                        $profil = ProfilParoki::first();
                    }
                } catch (\Throwable $e) {
                    $profil = null;
                }
            }
            $view->with('profilParoki', $profil);
        });
    }
}
