<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ProcurementSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $faker = Faker::create('id_ID');
            
            // 3 Suppliers
            $suppliers = [
                [
                    'id' => Str::ulid()->toString(),
                    'name' => 'Supplier Kopi Nusantara',
                    'contact_person' => $faker->name,
                    'phone_number' => '0813' . $faker->numerify('########'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'name' => 'Supplier Daging Segar',
                    'contact_person' => $faker->name,
                    'phone_number' => '0813' . $faker->numerify('########'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
                [
                    'id' => Str::ulid()->toString(),
                    'name' => 'Supplier Sayur Mayor',
                    'contact_person' => $faker->name,
                    'phone_number' => '0813' . $faker->numerify('########'),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            ];
            DB::table('procurement_suppliers')->insert($suppliers);

            $outlets = DB::table('core_outlets')->pluck('id')->toArray();
            $skus = DB::table('catalog_product_skus')->pluck('id')->toArray();
            $users = DB::table('auth_users')->pluck('id')->toArray();

            if (empty($outlets) || empty($skus) || empty($users)) {
                return;
            }

            $pos = [];
            $poItems = [];
            $grs = [];
            $grItems = [];

            // 15 POs / GRs
            for ($i = 0; $i < 15; $i++) {
                $poId = Str::ulid()->toString();
                $poNumber = 'PO-' . now()->format('Ymd') . '-' . str_pad($i + 1, 4, '0', STR_PAD_LEFT);
                $supplierId = $faker->randomElement($suppliers)['id'];
                $outletId = $faker->randomElement($outlets);
                $createdAt = Carbon::now()->subDays(rand(30, 60))->addHours(rand(1, 24));
                
                $selectedSkus = $faker->randomElements($skus, rand(3, 5));
                $totalAmount = 0;
                
                $poItemRecords = [];
                $grItemRecords = [];
                $grId = Str::ulid()->toString();
                $grNumber = str_replace('PO-', 'GR-', $poNumber);
                
                foreach ($selectedSkus as $skuId) {
                    $qty = rand(40, 60); 
                    $unitCost = rand(5, 20) * 1000;
                    $subtotal = $qty * $unitCost;
                    $totalAmount += $subtotal;

                    $poItemId = Str::ulid()->toString();
                    $poItemRecords[] = [
                        'id' => $poItemId,
                        'po_id' => $poId,
                        'sku_id' => $skuId,
                        'ordered_qty' => $qty,
                        'received_qty' => $qty,
                        'unit_cost' => $unitCost,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];

                    $grItemRecords[] = [
                        'id' => Str::ulid()->toString(),
                        'gr_id' => $grId,
                        'sku_id' => $skuId,
                        'accepted_qty' => $qty,
                        'rejected_qty' => 0,
                        'created_at' => $createdAt,
                        'updated_at' => $createdAt,
                    ];
                }

                $pos[] = [
                    'id' => $poId,
                    'po_number' => $poNumber,
                    'supplier_id' => $supplierId,
                    'destination_outlet_id' => $outletId,
                    'status' => 'completed',
                    'total_amount' => $totalAmount,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];
                
                $poItems = array_merge($poItems, $poItemRecords);

                $grs[] = [
                    'id' => $grId,
                    'gr_number' => $grNumber,
                    'po_id' => $poId,
                    'received_by_user_id' => $faker->randomElement($users),
                    'received_at' => $createdAt->copy()->addDays(1),
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ];
                
                $grItems = array_merge($grItems, $grItemRecords);
            }

            DB::table('procurement_purchase_orders')->insert($pos);
            
            foreach (array_chunk($poItems, 50) as $chunk) {
                DB::table('procurement_po_items')->insert($chunk);
            }
            DB::table('procurement_goods_receipts')->insert($grs);
            foreach (array_chunk($grItems, 50) as $chunk) {
                DB::table('procurement_gr_items')->insert($chunk);
            }
        });
    }
}
