<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('reserves:clear-expired', function () {
    $expiredCount = \App\Models\Reserve::where('status', 'reserved')
        ->where('expires_at', '<', now())
        ->update(['status' => 'cancelled']);
    
    $this->info("Cancelled {$expiredCount} expired reserves.");
})->purpose('Clear expired reserves');
