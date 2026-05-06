<?php

use App\Jobs\DistributeContractsJob;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Distribute contracts to operators every 5 minutes
Schedule::job(new DistributeContractsJob())->everyFiveMinutes();
