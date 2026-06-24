<?php

namespace App\Modules\Catalog\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;
use App\Exceptions\PosException;

class CatalogService
{
    public function createProduct(array $data)
    {
        return DB::transaction(function () use ($data) {
            $productId = (string) Str::ulid();

            DB::table('catalog_products')->insert([
                'id' => $productId,
                'category_id' => $data['category_id'] ?? null,
                'name' => $data['name'],
                'description' => $data['description'] ?? null,
                'has_variants' => $data['has_variants'],
                'main_image_url' => $data['main_image_url'] ?? null,
                'is_active' => true,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);

            $variantsToInsert = [];
            
            if (empty($data['variants'])) {
                 throw new PosException(422, '02', '02', __('messages.missing_variant_data'));
            }

            foreach ($data['variants'] as $variant) {
                $exists = DB::table('catalog_product_skus')->where('sku_code', $variant['sku_code'])->exists();
                if ($exists) {
                    throw new PosException(422, '02', '01', __('messages.invalid_variant_data', ['sku' => $variant['sku_code']]));
                }

                $variantsToInsert[] = [
                    'id' => (string) Str::ulid(),
                    'product_id' => $productId,
                    'sku_code' => $variant['sku_code'],
                    'barcode' => $variant['barcode'] ?? null,
                    'attributes' => isset($variant['attributes']) ? json_encode($variant['attributes']) : null,
                    'price' => $variant['price'],
                    'variant_image_url' => $variant['variant_image_url'] ?? null,
                    'is_active' => true,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ];
            }

            DB::table('catalog_product_skus')->insert($variantsToInsert);

            return [
                'product_id' => $productId,
                'name' => $data['name'],
                'variants_count' => count($variantsToInsert)
            ];
        });
    }
}
