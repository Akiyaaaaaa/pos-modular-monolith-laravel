<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Str;

class CalculateGrossProfit extends Command
{
    protected $signature = 'pos:calculate-gross-profit {date?}';
    protected $description = 'Calculate daily gross profit and save to report_daily_profits';

    public function handle()
    {
        $date = $this->argument('date') ?? Carbon::today()->toDateString();
        
        $this->info("Calculating gross profit for {$date}...");

        $sales = DB::table('sales_orders')
            ->whereDate('created_at', $date)
            ->where('status', 'completed')
            ->sum('grand_total');

        // Simple COGS assumption since we don't have purchasing table joined in this simple mockup
        $cogs = $sales * 0.6; // Assuming 60% COGS

        $grossProfit = $sales - $cogs;

        DB::table('report_daily_profits')->updateOrInsert(
            ['report_date' => $date],
            [
                'id' => (string) Str::ulid(),
                'total_revenue' => $sales,
                'total_cogs' => $cogs,
                'gross_profit' => $grossProfit,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]
        );

        $this->info("Gross profit calculated: Revenue: {$sales}, Profit: {$grossProfit}");
    }
}
