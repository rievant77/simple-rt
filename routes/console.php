<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Schedule reminders to run daily at 8 AM
Schedule::command('reminders:send')->dailyAt('08:00')
    ->description('Send reminder notifications');

// Optional: Run tunggakan reminder weekly on Monday
Schedule::command('reminders:send --type=tunggakan')->weeklyOn(1, '09:00')
    ->description('Weekly tunggakan reminder');
