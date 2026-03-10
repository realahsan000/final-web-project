<?php

namespace App\Providers;

use App\Events\ReportCompleted;
use App\Listeners\SendReportReadySms;
use Illuminate\Support\Facades\Event;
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

        // R22: SMS notification when report is completed
        Event::listen(ReportCompleted::class, SendReportReadySms::class);
    }
}
