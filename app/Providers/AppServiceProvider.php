<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Models\KunjunganDetail;
use App\Observers\KunjunganDetailObserver;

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
        // Register observers untuk auto-sync data
        KunjunganDetail::observe(KunjunganDetailObserver::class);
    }
}
