<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CatalogSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $products = [
                [
                    'name' => 'Specialty Filter Coffee',
                    'variants' => [
                        'Beans' => ['Arabica Gayo', 'Robusta Temanggung'],
                        'Suhu' => ['Hot', 'Ice']
                    ],
                    'base_price' => 35000,
                ],
                [
                    'name' => 'Ayam Bakar Madu',
                    'variants' => [
                        'Bagian' => ['Dada', 'Paha'],
                        'Level Pedas' => ['1', '2', '3']
                    ],
                    'base_price' => 25000,
                ],
                [
                    'name' => 'Bebek Bakar Rica',
                    'variants' => [
                        'Bagian' => ['Dada', 'Paha'],
                        'Level Pedas' => ['1', '2', '3']
                    ],
                    'base_price' => 30000,
                ],
                [
                    'name' => 'Kopi Susu Gula Aren',
                    'variants' => [
                        'Suhu' => ['Hot', 'Ice'],
                        'Ukuran' => ['Reguler', 'Large']
                    ],
                    'base_price' => 20000,
                ],
                [
                    'name' => 'Mie Ayam Rumput Spesial',
                    'variants' => [],
                    'base_price' => 15000,
                ],
                [
                    'name' => 'Nasi Goreng Babat Semarang',
                    'variants' => [
                        'Level Pedas' => ['Sedang', 'Pedas']
                    ],
                    'base_price' => 25000,
                ],
                [
                    'name' => 'Espresso',
                    'variants' => [],
                    'base_price' => 18000,
                ],
                [
                    'name' => 'Es Teh Manis',
                    'variants' => [
                        'Ukuran' => ['Reguler', 'Jumbo'],
                        'Gula' => ['Normal', 'Less Sugar']
                    ],
                    'base_price' => 8000,
                ],
                [
                    'name' => 'Kentang Goreng',
                    'variants' => [
                        'Bumbu' => ['Asin', 'Keju', 'BBQ']
                    ],
                    'base_price' => 15000,
                ],
                [
                    'name' => 'Pisang Goreng Coklat Keju',
                    'variants' => [],
                    'base_price' => 12000,
                ]
            ];

            $productInserts = [];
            $skuInserts = [];
            $skuCounter = 1;

            foreach ($products as $index => $prod) {
                $productId = Str::ulid()->toString();
                $hasVariants = !empty($prod['variants']);
                
                $productInserts[] = [
                    'id' => $productId,
                    'category_id' => null, // Assuming no category schema defined
                    'name' => $prod['name'],
                    'has_variants' => $hasVariants,
                    'is_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (!$hasVariants) {
                    $skuInserts[] = [
                        'id' => Str::ulid()->toString(),
                        'product_id' => $productId,
                        'sku_code' => 'SKU-' . str_pad($skuCounter++, 4, '0', STR_PAD_LEFT),
                        'attributes' => null,
                        'price' => $prod['base_price'],
                        'is_active' => true,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                } else {
                    $combinations = [[]];
                    foreach ($prod['variants'] as $key => $values) {
                        $newCombinations = [];
                        foreach ($combinations as $combination) {
                            foreach ($values as $value) {
                                $newCombinations[] = array_merge($combination, [$key => $value]);
                            }
                        }
                        $combinations = $newCombinations;
                    }

                    foreach ($combinations as $combo) {
                        $skuInserts[] = [
                            'id' => Str::ulid()->toString(),
                            'product_id' => $productId,
                            'sku_code' => 'SKU-' . str_pad($skuCounter++, 4, '0', STR_PAD_LEFT),
                            'attributes' => json_encode($combo),
                            'price' => $prod['base_price'] + (rand(0, 2) * 2000), 
                            'is_active' => true,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ];
                    }
                }
            }

            DB::table('catalog_products')->insert($productInserts);
            
            foreach (array_chunk($skuInserts, 50) as $chunk) {
                DB::table('catalog_product_skus')->insert($chunk);
            }
        });
    }
}
