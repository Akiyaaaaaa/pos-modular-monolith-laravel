<?php

namespace App\Modules\Sync\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Modules\Sync\Services\SyncService;
use App\Traits\ApiResponse;

class SyncController extends Controller
{
    use ApiResponse;

    protected $syncService;

    public function __construct(SyncService $syncService)
    {
        $this->syncService = $syncService;
    }

    public function catalog(Request $request)
    {
        $lastSyncAt = $request->query('last_sync_at');
        
        $data = $this->syncService->getCatalogDelta($lastSyncAt);
        
        return $this->successResponse('Catalog sync data retrieved', $data);
    }

    public function transactions(Request $request)
    {
        $transactions = $request->input('transactions', []);
        
        if (!is_array($transactions) || empty($transactions)) {
            return $this->errorResponse('Invalid or empty transactions payload', 400, '06', '01');
        }
        
        $result = $this->syncService->processBatchTransactions($transactions);
        
        return $this->successResponse('Batch transactions processed successfully', $result);
    }
}
