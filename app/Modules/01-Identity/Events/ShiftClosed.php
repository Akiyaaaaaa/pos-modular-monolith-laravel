<?php

namespace App\Modules\Identity\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

readonly class ShiftClosed
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public string $shiftId,
        public string $outletId,
        public float $systemExpectedCash,
        public float $actualCashAmount
    ) {}
}
