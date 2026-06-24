<?php

namespace App\Modules\Identity\Listeners;

use App\Modules\Identity\Events\ShiftClosed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CalculateCashDiscrepancy implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ShiftClosed $event): void
    {
        $discrepancy = $event->actualCashAmount - $event->systemExpectedCash;

        if ($discrepancy != 0) {
            $type = $discrepancy > 0 ? 'OVERAGE' : 'SHORTAGE';
            
            Log::warning("Cash Discrepancy Detected ($type)", [
                'shift_id' => $event->shiftId,
                'outlet_id' => $event->outletId,
                'expected' => $event->systemExpectedCash,
                'actual' => $event->actualCashAmount,
                'discrepancy' => abs($discrepancy)
            ]);
        }
    }

    public function failed(ShiftClosed $event, \Throwable $exception): void
    {
        Log::error('CalculateCashDiscrepancy Failed: ' . $exception->getMessage(), [
            'shift_id' => $event->shiftId,
            'code' => '01-ERR-01'
        ]);
    }
}
