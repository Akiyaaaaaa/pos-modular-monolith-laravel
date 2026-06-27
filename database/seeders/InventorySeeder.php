<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $outlets = DB::table('core_outlets')->pluck('id')->toArray();
            $skus = DB::table('catalog_product_skus')->pluck('id')->toArray();
            $grs = DB::table('procurement_goods_receipts')->pluck('id')->toArray();

            if (empty($outlets) || empty($skus)) {
                return;
            }

            $stocks = [];
            $mutations = [];

            foreach ($outlets as $outletId) {
                foreach ($skus as $skuId) {
                    $stockQty = rand(120, 250); // Guarantee > 100 per Outlet and SKU
                    
                    $stocks[] = [
                        'id' => Str::ulid()->toString(),
                        'sku_id' => $skuId,
                        'outlet_id' => $outletId,
                        'available_qty' => $stockQty,
                        'reserved_qty' => 0,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];

                    $mutations[] = [
                        'id' => Str::ulid()->toString(),
                        'sku_id' => $skuId,
                        'outlet_id' => $outletId,
                        'mutation_type' => 'restock',
                        'qty_change' => $stockQty,
                        'reference_id' => !empty($grs) ? $grs[array_rand($grs)] : null,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }

            foreach (array_chunk($stocks, 100) as $chunk) {
                DB::table('inventory_stocks')->insert($chunk);
            }

            foreach (array_chunk($mutations, 100) as $chunk) {
                DB::table('inventory_mutations')->insert($chunk);
            }
        });
    }
}
