<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
Schedule::command('stock:update-status')
                 ->dailyAt('00:00')          // Runs at midnight every day
                 ->withoutOverlapping()       // Prevent concurrent runs
                 ->runInBackground()          // Non-blocking
                 ->appendOutputTo(storage_path('logs/stock-scheduler.log'));
