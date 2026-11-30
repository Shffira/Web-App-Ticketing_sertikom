<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pesanan yang tidak dibayar dalam 24 jam dilepas agar kuota tiket kembali tersedia.
Schedule::command('orders:expire-pending')->hourly();
