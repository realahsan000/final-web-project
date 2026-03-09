<?php

namespace App\Providers;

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
        \App\Models\Reagent::observe(\App\Observers\ReagentObserver::class);
        \App\Models\ReagentBatch::observe(\App\Observers\ReagentBatchObserver::class);
    }
}
