<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

\Illuminate\Support\Facades\Schedule::command('pos:sync-redis-stock-to-db')->everyFiveMinutes();
\Illuminate\Support\Facades\Schedule::command('pos:calculate-gross-profit')->dailyAt('23:59');
\Illuminate\Support\Facades\Schedule::command('pos:toggle-scheduled-promos')->everyMinute();
