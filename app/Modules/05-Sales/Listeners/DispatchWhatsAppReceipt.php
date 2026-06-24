<?php

namespace App\Modules\Sales\Listeners;

use App\Modules\Sales\Events\TransactionCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class DispatchWhatsAppReceipt implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionCreated $event): void
    {
        // Mocking WhatsApp API call
        Log::info('WhatsApp Receipt Dispatched', [
            'order_id' => $event->orderId,
            'customer_id' => $event->customerId,
            'grand_total' => $event->grandTotal,
        ]);
    }

    public function failed(TransactionCreated $event, \Throwable $exception): void
    {
        Log::error('DispatchWhatsAppReceipt Failed: ' . $exception->getMessage(), [
            'order_id' => $event->orderId,
            'code' => '05-ERR-02'
        ]);
    }
}
