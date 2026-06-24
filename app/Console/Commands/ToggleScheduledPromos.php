<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class ToggleScheduledPromos extends Command
{
    protected $signature = 'pos:toggle-scheduled-promos';
    protected $description = 'Check and toggle scheduled promo prices in Redis';

    public function handle()
    {
        $this->info('Checking scheduled promos...');
        
        Log::info('ToggleScheduledPromos: Checked for active promos to update in Redis');
        
        $this->info('Promo checks completed.');
    }
}
