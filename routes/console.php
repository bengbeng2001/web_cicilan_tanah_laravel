<?php

use App\Console\Commands\BatalkanPesananKedaluwarsa;
use App\Console\Commands\UpdateTagihanTerlambat;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command(UpdateTagihanTerlambat::class)
    ->dailyAt('01:00')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(60);

Schedule::command(BatalkanPesananKedaluwarsa::class)
    ->dailyAt('01:10')
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping(60);
