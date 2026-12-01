<?php

namespace App\Providers;

use App\Listeners\AuthActivityListener;
use App\Models\AgendaKegiatan;
use App\Models\Berita;
use App\Models\GaleriAlbum;
use App\Models\JadwalEkaristi;
use App\Models\ProfilParoki;
use App\Models\Renungan;
use App\Models\User;
use App\Observers\ActivityLogObserver;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Event;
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

        // Event listener otomatis untuk aktivitas otentikasi (Login, Failed, Logout)
        Event::subscribe(AuthActivityListener::class);

        // Model Observers untuk pencatatan otomatis perubahan data utama
        Berita::observe(ActivityLogObserver::class);
        Renungan::observe(ActivityLogObserver::class);
        JadwalEkaristi::observe(ActivityLogObserver::class);
        AgendaKegiatan::observe(ActivityLogObserver::class);
        GaleriAlbum::observe(ActivityLogObserver::class);
        User::observe(ActivityLogObserver::class);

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
