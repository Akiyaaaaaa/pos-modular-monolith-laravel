<?php

namespace App\Modules\Catalog\Repositories;

use Illuminate\Support\Facades\DB;

class CatalogRepository
{
    /**
     * Find SKUs by JSONB attributes.
     * Example usage: findSkusByAttributes(['ukuran' => 'Reguler', 'suhu' => 'Dingin'])
     *
     * @param array $attributes Key-value pairs to filter by.
     * @return \Illuminate\Support\Collection
     */
    public function findSkusByAttributes(array $attributes)
    {
        $query = DB::table('catalog_product_skus')->where('is_active', true);

        foreach ($attributes as $key => $value) {
            $query->where('attributes->' . $key, $value);
        }

        return $query->get();
    }
}
