<?php

use App\Jobs\Inventory\CheckExpiredBatchesJob;
use App\Jobs\Inventory\CheckExpiringBatchesJob;
use App\Jobs\Inventory\CheckLowStockJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('migrate:fresh --seed')->twiceDaily(0, 12);

Schedule::job(new CheckLowStockJob)->dailyAt('08:00');
Schedule::job(new CheckExpiringBatchesJob)->dailyAt('09:00');
Schedule::job(new CheckExpiredBatchesJob)->dailyAt('00:01');

