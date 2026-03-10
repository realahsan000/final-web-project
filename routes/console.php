<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// R19: Check low stock levels daily
Schedule::command('inventory:check-low-stock')->daily();

// R20: Check batch expiry dates daily
Schedule::command('inventory:check-expiry-dates')->daily();

// R21: Automated database backup daily at 2:00 AM
Schedule::command('backup:run')->dailyAt('02:00');
