<?php

use App\Models\SystemSetting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Get the configured sensor simulation interval.
$simulationInterval = (int) SystemSetting::getValue(
    'simulation_interval',
    '1'
);

// Keep the interval within the allowed range.
$simulationInterval = max(1, min(60, $simulationInterval));

// Schedule sensor simulation using the administrator's setting.
Schedule::command('sensors:simulate')
    ->cron("*/{$simulationInterval} * * * *");

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
