<?php

use App\Models\SystemSetting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

// Check the configured interval when the scheduler evaluates the task.
Schedule::command('sensors:simulate')
    ->everyMinute()
    ->when(function (): bool {
        $simulationInterval = (int) SystemSetting::getValue(
            'simulation_interval',
            '1'
        );

        // Keep the interval within the allowed range.
        $simulationInterval = max(1, min(60, $simulationInterval));

        // Run only when the current minute matches the interval.
        return now()->minute % $simulationInterval === 0;
    });

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');
