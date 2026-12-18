<?php

namespace App\Providers;

use App\Models\Pengumuman;
use App\Models\Sekolah;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Carbon::setLocale('id');
        Paginator::useBootstrapFive();

        View::composer('*', function ($view) {
            if (Schema::hasTable('sekolahs')) {
                $view->with('globalSekolah', Sekolah::first());
            } else {
                $view->with('globalSekolah', null);
            }

            if (Schema::hasTable('pengumumans')) {
                $view->with('globalNotifs', Pengumuman::latest()->take(5)->get());
            } else {
                $view->with('globalNotifs', collect());
            }
        });
    }
}
