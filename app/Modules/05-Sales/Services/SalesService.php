<?php

namespace App\Modules\Sales\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redis;
use App\Exceptions\PosException;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SalesService
{
    public function checkout(array $data)
    {
        $outletId = $data['outlet_id'];
        $items = $data['items'];
        $reservedStockKeys = [];

        try {
            foreach ($items as $item) {
                $skuId = $item['sku_id'];
                $qty = $item['qty'];
                $redisKey = "pos:stock:{$outletId}:{$skuId}";

                $remainingStock = Redis::decrby($redisKey, $qty);

                if ($remainingStock < 0) {
                    Redis::incrby($redisKey, $qty);
                    
                    $this->rollbackRedisStock($reservedStockKeys);

                    throw new PosException(400, '05', '01', __('messages.checkout_stock_insufficient', ['sku' => $skuId]));
                }

                $reservedStockKeys[] = [
                    'key' => $redisKey,
                    'qty' => $qty
                ];
            }

            $result = DB::transaction(function () use ($data) {
                $orderId = (string) Str::ulid();
                $receiptNumber = 'REC-' . strtoupper(Str::random(8));

                DB::table('sales_orders')->insert([
                    'id' => $orderId,
                    'receipt_number' => $receiptNumber,
                    'outlet_id' => $data['outlet_id'],
                    'cashier_user_id' => $data['cashier_user_id'],
                    'customer_id' => $data['customer_id'] ?? null,
                    'subtotal' => $data['subtotal'],
                    'tax_amount' => $data['tax_amount'] ?? 0,
                    'discount_amount' => $data['discount_amount'] ?? 0,
                    'grand_total' => $data['grand_total'],
                    'payment_method' => $data['payment_method'],
                    'status' => 'completed',
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);

                $itemsToInsert = [];
                $mutations = [];

                foreach ($data['items'] as $item) {
                    $itemsToInsert[] = [
                        'id' => (string) Str::ulid(),
                        'order_id' => $orderId,
                        'sku_id' => $item['sku_id'],
                        'snapshot_product_name' => $item['snapshot_product_name'],
                        'snapshot_attributes' => isset($item['snapshot_attributes']) ? json_encode($item['snapshot_attributes']) : null,
                        'qty' => $item['qty'],
                        'unit_price' => $item['unit_price'],
                        'subtotal' => $item['subtotal'],
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ];
                }

                DB::table('sales_order_items')->insert($itemsToInsert);

                event(new \App\Modules\Sales\Events\TransactionCreated(
                    $orderId,
                    $data['outlet_id'],
                    $data['customer_id'] ?? null,
                    $data['grand_total'],
                    $data['items']
                ));

                return [
                    'order_id' => $orderId,
                    'receipt_number' => $receiptNumber
                ];
            });

            return $result;

        } catch (\Exception $e) {
            if (!($e instanceof PosException)) {
                $this->rollbackRedisStock($reservedStockKeys);
            }
            throw $e;
        }
    }

    private function rollbackRedisStock(array $reservedStockKeys)
    {
        foreach ($reservedStockKeys as $reserve) {
            Redis::incrby($reserve['key'], $reserve['qty']);
        }
    }

    public function holdCart(string $outletId, string $cartId, array $data)
    {
        $redisKey = "pos:hold:{$outletId}:{$cartId}";
        Redis::setex($redisKey, 86400, json_encode($data));
    }

    public function getHeldCart(string $outletId, string $cartId)
    {
        $redisKey = "pos:hold:{$outletId}:{$cartId}";
        $data = Redis::get($redisKey);
        
        if (!$data) {
            throw new PosException(404, '05', '02', __('messages.cart_not_found'));
        }
        
        return json_decode($data, true);
    }
}
