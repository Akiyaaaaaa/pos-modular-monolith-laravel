<?php

namespace App\Modules\Sync\Services;

use Illuminate\Support\Facades\DB;
use App\Exceptions\PosException;
use Carbon\Carbon;
use Illuminate\Support\Str;

class SyncService
{
    public function getCatalogDelta(?string $lastSyncAt)
    {
        $query = DB::table('catalog_products')->where('is_active', true);
        $skuQuery = DB::table('catalog_product_skus')->where('is_active', true);

        if ($lastSyncAt) {
            $query->where('updated_at', '>', $lastSyncAt);
            $skuQuery->where('updated_at', '>', $lastSyncAt);
        }

        $products = $query->get();
        $productIds = $products->pluck('id')->toArray();

        $skus = DB::table('catalog_product_skus')
            ->where('is_active', true)
            ->where(function ($q) use ($productIds, $lastSyncAt) {
                if (!empty($productIds)) {
                    $q->whereIn('product_id', $productIds);
                }
                if ($lastSyncAt) {
                    $q->orWhere('updated_at', '>', $lastSyncAt);
                }
            })
            ->get();

        return [
            'products' => $products,
            'skus' => $skus,
            'server_time' => Carbon::now()->toDateTimeString()
        ];
    }

    public function processBatchTransactions(array $transactions)
    {
        return DB::transaction(function () use ($transactions) {
            $processedIds = [];

            foreach ($transactions as $txn) {
                $orderId = $txn['id'];
                
                $exists = DB::table('sales_orders')->where('id', $orderId)->exists();
                
                if (!$exists) {
                    DB::table('sales_orders')->insert([
                        'id' => $orderId,
                        'receipt_number' => $txn['receipt_number'] ?? ('REC-' . strtoupper(Str::random(8))),
                        'outlet_id' => $txn['outlet_id'],
                        'cashier_user_id' => $txn['cashier_user_id'],
                        'customer_id' => $txn['customer_id'] ?? null,
                        'subtotal' => $txn['subtotal'],
                        'tax_amount' => $txn['tax_amount'] ?? 0,
                        'discount_amount' => $txn['discount_amount'] ?? 0,
                        'grand_total' => $txn['grand_total'],
                        'payment_method' => $txn['payment_method'],
                        'status' => $txn['status'] ?? 'completed',
                        'created_at' => $txn['created_at'] ?? Carbon::now(),
                        'updated_at' => Carbon::now(),
                    ]);

                    $itemsToInsert = [];
                    foreach ($txn['items'] as $item) {
                        $itemsToInsert[] = [
                            'id' => $item['id'] ?? (string) Str::ulid(),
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

                    $mutations = [];
                    foreach ($txn['items'] as $item) {
                        $mutations[] = [
                            'id' => (string) Str::ulid(),
                            'sku_id' => $item['sku_id'],
                            'outlet_id' => $txn['outlet_id'],
                            'mutation_type' => 'sales',
                            'qty_change' => -$item['qty'],
                            'reference_id' => $orderId,
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ];
                    }
                    DB::table('inventory_mutations')->insert($mutations);

                    if (!empty($txn['customer_id'])) {
                        $pointsEarned = $txn['grand_total'] * 0.01;
                        
                        DB::table('crm_loyalty_ledgers')->insert([
                            'id' => (string) Str::ulid(),
                            'customer_id' => $txn['customer_id'],
                            'transaction_id' => $orderId,
                            'points_change' => $pointsEarned,
                            'description' => 'Points earned from transaction ' . ($txn['receipt_number'] ?? $orderId),
                            'created_at' => Carbon::now(),
                            'updated_at' => Carbon::now(),
                        ]);

                        DB::table('crm_customers')
                            ->where('id', $txn['customer_id'])
                            ->increment('current_points', $pointsEarned);
                    }
                }
                
                $processedIds[] = $orderId;
            }

            return ['processed_count' => count($processedIds), 'processed_ids' => $processedIds];
        });
    }
}
