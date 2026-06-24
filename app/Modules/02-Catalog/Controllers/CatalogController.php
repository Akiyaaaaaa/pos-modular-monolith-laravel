<?php

namespace App\Modules\Catalog\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Catalog\Requests\StoreProductRequest;
use App\Modules\Catalog\Services\CatalogService;
use App\Traits\ApiResponse;

class CatalogController extends Controller
{
    use ApiResponse;

    protected $catalogService;

    public function __construct(CatalogService $catalogService)
    {
        $this->catalogService = $catalogService;
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        
        $product = $this->catalogService->createProduct($data);
        
        return $this->successResponse('Product created successfully', $product, 201);
    }
}
