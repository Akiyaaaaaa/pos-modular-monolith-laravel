<?php

namespace App\Modules\Procurement\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePurchaseOrderRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'supplier_id' => 'required|string', // assuming ULID as string
            'destination_outlet_id' => 'required|string',
            'status' => 'required|in:draft,submitted',
            'items' => 'required|array|min:1',
            'items.*.sku_id' => 'required|string',
            'items.*.ordered_qty' => 'required|numeric|min:0.01',
            'items.*.unit_cost' => 'required|numeric|min:0',
        ];
    }
}
