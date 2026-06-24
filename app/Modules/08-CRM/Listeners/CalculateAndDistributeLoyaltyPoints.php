<?php

namespace App\Modules\CRM\Listeners;

use App\Modules\Sales\Events\TransactionCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CalculateAndDistributeLoyaltyPoints implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionCreated $event): void
    {
        if (empty($event->customerId)) {
            return;
        }

        DB::transaction(function () use ($event) {
            $pointsEarned = $event->grandTotal * 0.01;

            DB::table('crm_loyalty_ledgers')->insert([
                'id' => (string) Str::ulid(),
                'customer_id' => $event->customerId,
                'transaction_id' => $event->orderId,
                'points_change' => $pointsEarned,
                'description' => 'Points earned from POS transaction',
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            DB::table('crm_customers')
                ->where('id', $event->customerId)
                ->increment('current_points', $pointsEarned);
        });
    }

    public function failed(TransactionCreated $event, \Throwable $exception): void
    {
        Log::error('CalculateAndDistributeLoyaltyPoints Failed: ' . $exception->getMessage(), [
            'order_id' => $event->orderId,
            'customer_id' => $event->customerId,
            'code' => '08-ERR-01'
        ]);
    }
}
