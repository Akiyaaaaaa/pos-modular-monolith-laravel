<?php

namespace App\Modules\Inventory\Listeners;

use App\Modules\Procurement\Events\GoodsReceiptApproved;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;

class IncrementStockAndRecordMutation
{
    /**
     * Handle the event.
     */
    public function handle(GoodsReceiptApproved $event): void
    {
        $outletId = $event->outletId;
        $grId = $event->goodsReceiptId;

        DB::transaction(function () use ($event, $outletId, $grId) {
            foreach ($event->items as $item) {
                $skuId = $item['sku_id'];
                $qty = $item['accepted_qty'];

                $stock = DB::table('inventory_stocks')
                    ->where('sku_id', $skuId)
                    ->where('outlet_id', $outletId)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    DB::table('inventory_stocks')
                        ->where('id', $stock->id)
                        ->increment('available_qty', $qty, ['updated_at' => Carbon::now()]);
                } else {
                    DB::table('inventory_stocks')->insert([
                        'id' => (string) Str::ulid(),
                        'sku_id' => $skuId,
                        'outlet_id' => $outletId,
                        'available_qty' => $qty,
                        'reserved_qty' => 0,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }

                DB::table('inventory_mutations')->insert([
                    'id' => (string) Str::ulid(),
                    'sku_id' => $skuId,
                    'outlet_id' => $outletId,
                    'mutation_type' => 'restock',
                    'qty_change' => $qty,
                    'reference_id' => $grId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        });
    }
}
