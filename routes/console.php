<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('notifikasi:pengingat-kandidat-reserved')->dailyAt('08:00');
Schedule::command('notifikasi:pengingat-wawancara-hari-ini')->dailyAt('07:00');
Schedule::command('pipeline:auto-reject-reserved')->dailyAt('00:05');
Schedule::command('audit:prune')->dailyAt('03:00');
