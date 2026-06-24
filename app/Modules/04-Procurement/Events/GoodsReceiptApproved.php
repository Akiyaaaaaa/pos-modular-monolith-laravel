<?php

namespace App\Modules\Procurement\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class GoodsReceiptApproved
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $goodsReceiptId;
    public $poId;
    public $items; // array of ['sku_id' => ..., 'accepted_qty' => ...]
    public $outletId;

    /**
     * Create a new event instance.
     */
    public function __construct(string $goodsReceiptId, string $poId, string $outletId, array $items)
    {
        $this->goodsReceiptId = $goodsReceiptId;
        $this->poId = $poId;
        $this->outletId = $outletId;
        $this->items = $items;
    }
}
