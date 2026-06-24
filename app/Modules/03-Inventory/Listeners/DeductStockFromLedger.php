<?php

namespace App\Modules\Inventory\Listeners;

use App\Modules\Sales\Events\TransactionCreated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Carbon\Carbon;

class DeductStockFromLedger implements ShouldQueue
{
    use InteractsWithQueue;

    public function handle(TransactionCreated $event): void
    {
        DB::transaction(function () use ($event) {
            $mutations = [];

            foreach ($event->items as $item) {
                $mutations[] = [
                    'id' => (string) Str::ulid(),
                    'sku_id' => $item['sku_id'],
                    'outlet_id' => $event->outletId,
                    'mutation_type' => 'sales',
                    'qty_change' => -$item['qty'],
                    'reference_id' => $event->orderId,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];

                $stock = DB::table('inventory_stocks')
                    ->where('sku_id', $item['sku_id'])
                    ->where('outlet_id', $event->outletId)
                    ->lockForUpdate()
                    ->first();

                if ($stock) {
                    DB::table('inventory_stocks')
                        ->where('id', $stock->id)
                        ->decrement('available_qty', $item['qty'], ['updated_at' => Carbon::now()]);
                } else {
                    DB::table('inventory_stocks')->insert([
                        'id' => (string) Str::ulid(),
                        'sku_id' => $item['sku_id'],
                        'outlet_id' => $event->outletId,
                        'available_qty' => -$item['qty'],
                        'reserved_qty' => 0,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);
                }
            }

            DB::table('inventory_mutations')->insert($mutations);
        });
    }

    public function failed(TransactionCreated $event, \Throwable $exception): void
    {
        Log::error('DeductStockFromLedger Failed: ' . $exception->getMessage(), [
            'order_id' => $event->orderId,
            'outlet_id' => $event->outletId,
            'code' => '03-ERR-01'
        ]);
    }
}
