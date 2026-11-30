<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Scheduled Commands (SRS NFR-19, State Machine Diagram)
|--------------------------------------------------------------------------
|
| Jadwalkan auto-expire dan auto-complete booking.
| Jalankan: php artisan schedule:run (setiap menit via cron/task scheduler)
|
*/

// Auto-expire booking Pending yang melewati batas waktu pembayaran
// Dijalankan setiap menit untuk responsif (SRS NFR-19)
Schedule::command('booking:auto-expire')->everyMinute();

// Auto-complete booking Confirmed yang waktu bermainnya sudah berakhir
// Dijalankan setiap 5 menit
Schedule::command('booking:auto-complete')->everyFiveMinutes();
