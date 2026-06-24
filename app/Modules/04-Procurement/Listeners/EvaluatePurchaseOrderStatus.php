<?php

namespace App\Modules\Procurement\Listeners;

use App\Modules\Procurement\Events\GoodsReceiptApproved;
use Illuminate\Support\Facades\DB;

class EvaluatePurchaseOrderStatus
{
    /**
     * Handle the event.
     */
    public function handle(GoodsReceiptApproved $event): void
    {
        $poId = $event->poId;

        $items = DB::table('procurement_po_items')->where('po_id', $poId)->get();

        $allReceived = true;
        $anyReceived = false;

        foreach ($items as $item) {
            if ($item->received_qty < $item->ordered_qty) {
                $allReceived = false;
            }
            if ($item->received_qty > 0) {
                $anyReceived = true;
            }
        }

        $status = 'submitted';
        if ($allReceived) {
            $status = 'completed';
        } elseif ($anyReceived) {
            $status = 'partial_received';
        }

        DB::table('procurement_purchase_orders')
            ->where('id', $poId)
            ->update(['status' => $status]);
    }
}
