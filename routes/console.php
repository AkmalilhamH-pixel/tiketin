<?php

use App\Services\SeatLocker;
use Illuminate\Support\Facades\Schedule;

// Lepas kursi yang kunci 10 menitnya sudah habis (jalankan: php artisan schedule:work)
Schedule::call(fn () => SeatLocker::release())->everyMinute();
