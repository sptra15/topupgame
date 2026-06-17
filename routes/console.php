<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

/*
|--------------------------------------------------------------------------
| ARTISAN CONSOLE COMMANDS
|--------------------------------------------------------------------------
|
| File ini digunakan untuk mendaftarkan command console sederhana
| serta jadwal otomatis Laravel Scheduler.
|
*/

/**
 * Command bawaan Laravel.
 *
 * Jalankan menggunakan:
 *
 * php artisan inspire
 */
Artisan::command(
    'inspire',
    function (): void {
        $this->comment(
            Inspiring::quote()
        );
    }
)
    ->purpose(
        'Display an inspiring quote'
    );

/*
|--------------------------------------------------------------------------
| MEMBERSHIP EXPIRATION SCHEDULER
|--------------------------------------------------------------------------
|
| Memeriksa setiap jam:
|
| - invoice membership pending yang telah kedaluwarsa
| - user member yang masa aktif membership-nya telah habis
| - perubahan role member kembali menjadi user regular
| - notifikasi customer
|
*/

Schedule::command(
    'memberships:expire'
)
    ->hourly()
    ->withoutOverlapping();

/*
|--------------------------------------------------------------------------
| WALLET DEPOSIT EXPIRATION SCHEDULER
|--------------------------------------------------------------------------
|
| Memeriksa invoice deposit wallet setiap 15 menit.
|
| Invoice yang masih pending tetapi melewati expires_at akan:
|
| - diubah menjadi expired
| - dikunci menggunakan lockForUpdate()
| - menghasilkan notifikasi customer maksimal satu kali
|
*/

Schedule::command(
    'wallet-deposits:expire'
)
    ->everyFifteenMinutes()
    ->withoutOverlapping();
