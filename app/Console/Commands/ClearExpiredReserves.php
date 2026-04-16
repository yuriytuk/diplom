<?php

namespace App\Console\Commands;

use App\Models\Reserve;
use Illuminate\Console\Command;

class ClearExpiredReserves extends Command
{
    protected $signature = 'reserves:clear-expired';
    protected $description = 'Clear expired reserves';

    public function handle()
    {
        $expiredCount = Reserve::expired()->update(['status' => 'cancelled']);
        
        $this->info("Cancelled {$expiredCount} expired reserves.");
    }
}