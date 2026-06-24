<?php

namespace App\Modules\Procurement\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Exceptions\PosException;
use App\Modules\Procurement\Events\GoodsReceiptApproved;

class ProcurementService
{
    public function createPurchaseOrder(array $data)
    {
        return DB::transaction(function () use ($data) {
            $poId = (string) Str::ulid();
            $poNumber = 'PO-' . date('Ymd') . '-' . strtoupper(Str::random(4));
            
            $totalAmount = 0;
            foreach ($data['items'] as $item) {
                $totalAmount += $item['ordered_qty'] * $item['unit_cost'];
            }

            DB::table('procurement_purchase_orders')->insert([
                'id' => $poId,
                'po_number' => $poNumber,
                'supplier_id' => $data['supplier_id'],
                'destination_outlet_id' => $data['destination_outlet_id'],
                'status' => $data['status'], // draft or submitted
                'total_amount' => $totalAmount,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            $poItems = [];
            foreach ($data['items'] as $item) {
                $poItems[] = [
                    'id' => (string) Str::ulid(),
                    'po_id' => $poId,
                    'sku_id' => $item['sku_id'],
                    'ordered_qty' => $item['ordered_qty'],
                    'unit_cost' => $item['unit_cost'],
                    'received_qty' => 0,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }
            DB::table('procurement_po_items')->insert($poItems);

            return [
                'id' => $poId,
                'po_number' => $poNumber
            ];
        });
    }

    public function processGoodsReceipt(array $data)
    {
        return DB::transaction(function () use ($data) {
            $poId = $data['po_id'];
            
            $po = DB::table('procurement_purchase_orders')->where('id', $poId)->lockForUpdate()->first();
            
            if (!$po) {
                throw new PosException(404, '04', '01', __('messages.po_not_found'));
            }

            if (in_array($po->status, ['completed', 'cancelled'])) {
                throw new PosException(400, '04', '02', __('messages.gr_invalid_status'));
            }

            $grId = (string) Str::ulid();
            $grNumber = 'GR-' . date('Ymd') . '-' . strtoupper(Str::random(4));

            DB::table('procurement_goods_receipts')->insert([
                'id' => $grId,
                'gr_number' => $grNumber,
                'po_id' => $poId,
                'received_by_user_id' => $data['received_by_user_id'],
                'received_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            $grItemsToInsert = [];
            $acceptedItemsForEvent = [];

            foreach ($data['items'] as $item) {
                $skuId = $item['sku_id'];
                $acceptedQty = $item['accepted_qty'];
                $rejectedQty = $item['rejected_qty'];
                
                $poItem = DB::table('procurement_po_items')
                    ->where('po_id', $poId)
                    ->where('sku_id', $skuId)
                    ->lockForUpdate()
                    ->first();
                
                if ($poItem) {
                    $totalReceiving = $acceptedQty + $rejectedQty;
                    $remainingQty = $poItem->ordered_qty - $poItem->received_qty;
                    
                    if ($totalReceiving > $remainingQty) {
                        throw new PosException(400, '04', '03', __('messages.gr_qty_exceeded', ['sku' => $skuId]));
                    }
                }

                $grItemsToInsert[] = [
                    'id' => (string) Str::ulid(),
                    'gr_id' => $grId,
                    'sku_id' => $skuId,
                    'accepted_qty' => $acceptedQty,
                    'rejected_qty' => $rejectedQty,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                DB::table('procurement_po_items')
                    ->where('po_id', $poId)
                    ->where('sku_id', $skuId)
                    ->increment('received_qty', $acceptedQty + $rejectedQty);
                if ($acceptedQty > 0) {
                    $acceptedItemsForEvent[] = [
                        'sku_id' => $skuId,
                        'accepted_qty' => $acceptedQty
                    ];
                }
            }

            DB::table('procurement_gr_items')->insert($grItemsToInsert);

            event(new GoodsReceiptApproved($grId, $poId, $po->destination_outlet_id, $acceptedItemsForEvent));

            return [
                'id' => $grId,
                'gr_number' => $grNumber
            ];
        });
    }
}
