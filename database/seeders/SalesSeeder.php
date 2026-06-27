<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Carbon\Carbon;

class SalesSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $faker = Faker::create('id_ID');

            $users = DB::table('auth_users')
                ->join('hr_employees', 'auth_users.employee_id', '=', 'hr_employees.id')
                ->join('hr_positions', 'hr_employees.position_id', '=', 'hr_positions.id')
                ->whereIn('hr_positions.code', ['KSR', 'MGR'])
                ->select('auth_users.id', 'hr_employees.outlet_id')
                ->get();
                
            if ($users->isEmpty()) {
                $users = DB::table('auth_users')->get();
            }

            $customerIds = DB::table('crm_customers')->pluck('id')->toArray();
            
            $skusData = DB::table('catalog_product_skus')
                ->join('catalog_products', 'catalog_product_skus.product_id', '=', 'catalog_products.id')
                ->select(
                    'catalog_product_skus.id as sku_id',
                    'catalog_product_skus.price',
                    'catalog_product_skus.attributes',
                    'catalog_products.name as product_name'
                )
                ->get();

            if ($skusData->isEmpty() || $users->isEmpty()) {
                return;
            }

            $salesOrders = [];
            $salesOrderItems = [];
            $inventoryMutations = [];

            for ($i = 0; $i < 20; $i++) {
                $user = $faker->randomElement($users);
                $outletId = $user->outlet_id ?? DB::table('core_outlets')->first()->id;
                
                $orderId = Str::ulid()->toString();
                $receiptNumber = 'INV-' . now()->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
                $createdAt = Carbon::now()->subDays(rand(1, 30))->addHours(rand(8, 20));

                $numItems = rand(1, 4);
                $selectedSkus = $faker->randomElements($skusData->toArray(), $numItems);
                
                $subtotal = 0;

                foreach ($selectedSkus as $sku) {
                    $qty = rand(1, 3);
                    $unitPrice = $sku->price;
                    $itemSubtotal = $qty * $unitPrice;
                    $subtotal += $itemSubtotal;

                    $salesOrderItems[] = [
                        'id' => Str::ulid()->toString(),
                        'order_id' => $orderId,
                        'sku_id' => $sku->sku_id,
                        'snapshot_product_name' => $sku->product_name,
                        'snapshot_attributes' => $sku->attributes,
                        'qty' => $qty,
                        'unit_price' => $unitPrice,
                        'subtotal' => $itemSubtotal,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];
                    
                    $inventoryMutations[] = [
                        'id' => Str::ulid()->toString(),
                        'sku_id' => $sku->sku_id,
                        'outlet_id' => $outletId,
                        'mutation_type' => 'sales',
                        'qty_change' => -$qty,
                        'reference_id' => $orderId,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];
                }

                $taxAmount = $subtotal * 0.11; // 11% tax
                $discountAmount = rand(0, 1) ? 5000 : 0;
                $grandTotal = $subtotal + $taxAmount - $discountAmount;

                $salesOrders[] = [
                    'id' => $orderId,
                    'receipt_number' => $receiptNumber,
                    'outlet_id' => $outletId,
                    'cashier_user_id' => $user->id ?? $user->id,
                    'customer_id' => !empty($customerIds) ? $faker->randomElement($customerIds) : null,
                    'subtotal' => $subtotal,
                    'tax_amount' => $taxAmount,
                    'discount_amount' => $discountAmount,
                    'grand_total' => $grandTotal,
                    'payment_method' => $faker->randomElement(['cash', 'qris', 'debit']),
                    'status' => 'completed',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];
            }

            DB::table('sales_orders')->insert($salesOrders);
            
            foreach (array_chunk($salesOrderItems, 50) as $chunk) {
                DB::table('sales_order_items')->insert($chunk);
            }
            
            foreach (array_chunk($inventoryMutations, 50) as $chunk) {
                DB::table('inventory_mutations')->insert($chunk);
            }
            
            foreach ($inventoryMutations as $mut) {
                DB::table('inventory_stocks')
                    ->where('sku_id', $mut['sku_id'])
                    ->where('outlet_id', $mut['outlet_id'])
                    ->decrement('available_qty', abs($mut['qty_change']));
            }
        });
    }
}
