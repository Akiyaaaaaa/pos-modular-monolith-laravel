<?php

namespace App\Modules\Sales\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Sales\Services\SalesService;
use App\Traits\ApiResponse;

class SalesController extends Controller
{
    use ApiResponse;

    protected $salesService;

    public function __construct(SalesService $salesService)
    {
        $this->salesService = $salesService;
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'outlet_id' => 'required|string',
            'cashier_user_id' => 'required|string',
            'customer_id' => 'nullable|string',
            'subtotal' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
            'grand_total' => 'required|numeric|min:0',
            'payment_method' => 'required|string',
            'items' => 'required|array|min:1',
            'items.*.sku_id' => 'required|string',
            'items.*.snapshot_product_name' => 'required|string',
            'items.*.snapshot_attributes' => 'nullable|array',
            'items.*.qty' => 'required|numeric|min:0.01',
            'items.*.unit_price' => 'required|numeric|min:0',
            'items.*.subtotal' => 'required|numeric|min:0',
        ]);
        
        $result = $this->salesService->checkout($data);
        
        return $this->successResponse('Checkout successful', $result, 201);
    }

    public function holdCart(Request $request)
    {
        $data = $request->validate([
            'outlet_id' => 'required|string',
            'cart_id' => 'required|string',
            'cart_data' => 'required|array'
        ]);
        
        $this->salesService->holdCart($data['outlet_id'], $data['cart_id'], $data['cart_data']);
        
        return $this->successResponse('Cart held successfully');
    }

    public function getHeldCart(Request $request)
    {
        $outletId = $request->query('outlet_id');
        $cartId = $request->query('cart_id');
        
        if (!$outletId || !$cartId) {
            return $this->errorResponse('outlet_id and cart_id are required parameters', 400, '05', '03');
        }
        
        $cartData = $this->salesService->getHeldCart($outletId, $cartId);
        
        return $this->successResponse('Cart retrieved successfully', $cartData);
    }
}
