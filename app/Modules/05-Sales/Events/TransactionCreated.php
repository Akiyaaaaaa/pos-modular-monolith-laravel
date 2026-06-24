<?php

namespace App\Modules\Sales\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

readonly class TransactionCreated
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $orderId,
        public string $outletId,
        public ?string $customerId,
        public float $grandTotal,
        public array $items
    ) {}
}
