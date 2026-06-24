<?php

namespace App\Modules\Catalog\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'category_id' => 'nullable|string',
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'has_variants' => 'required|boolean',
            'main_image_url' => 'nullable|string',
            
            'variants' => 'required_if:has_variants,true|array',
            'variants.*.sku_code' => 'required|string|max:50',
            'variants.*.barcode' => 'nullable|string|max:50',
            'variants.*.price' => 'required|numeric|min:0',
            'variants.*.variant_image_url' => 'nullable|string',
            'variants.*.attributes' => 'nullable|array',
        ];
    }
}
