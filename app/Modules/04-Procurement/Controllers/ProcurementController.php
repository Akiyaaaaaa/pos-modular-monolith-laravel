<?php

namespace App\Modules\Procurement\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Procurement\Requests\StorePurchaseOrderRequest;
use App\Modules\Procurement\Requests\StoreGoodsReceiptRequest;
use App\Modules\Procurement\Services\ProcurementService;
use App\Traits\ApiResponse;

class ProcurementController extends Controller
{
    use ApiResponse;

    protected $procurementService;

    public function __construct(ProcurementService $procurementService)
    {
        $this->procurementService = $procurementService;
    }

    public function storePurchaseOrder(StorePurchaseOrderRequest $request)
    {
        $data = $request->validated();
        
        $result = $this->procurementService->createPurchaseOrder($data);
        
        return $this->successResponse('Purchase Order created successfully.', $result, 201);
    }

    public function storeGoodsReceipt(StoreGoodsReceiptRequest $request)
    {
        $data = $request->validated();
        
        $result = $this->procurementService->processGoodsReceipt($data);
        
        return $this->successResponse('Goods Receipt processed successfully.', $result, 201);
    }
}
