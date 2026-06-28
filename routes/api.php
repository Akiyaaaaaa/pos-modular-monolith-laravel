<?php

use Illuminate\Support\Facades\Route;

// 01-Identity
use App\Modules\Identity\Controllers\AuthController;
use App\Modules\Identity\Controllers\ProfileController;
use App\Modules\Identity\Controllers\ShiftController;

// 02-Catalog
use App\Modules\Catalog\Controllers\CatalogController;

// 04-Procurement
use App\Modules\Procurement\Controllers\ProcurementController;

// 05-Sales
use App\Modules\Sales\Controllers\SalesController;

// 06-Sync
use App\Modules\Sync\Controllers\SyncController;

// 09-HR
use App\Modules\HR\Controllers\DepartmentController;
use App\Modules\HR\Controllers\EmployeeController;
use App\Modules\HR\Controllers\PositionController;

Route::prefix('v1')->group(function () {

    // 01-Identity
    Route::post('/auth/login', [AuthController::class, 'login']);
    Route::post('/auth/pin-login', [AuthController::class, 'pinLogin']);


    Route::middleware('auth:sanctum')->group(function () {

        // 01-Identity
        Route::post('/auth/logout', [AuthController::class, 'logout']);

        Route::put('/auth/profile/password', [ProfileController::class, 'updatePassword']);
        Route::put('/auth/profile/pin', [ProfileController::class, 'updatePin']);
        Route::post('/auth/profile/photo', [ProfileController::class, 'updatePhoto']);

        Route::post('/shift/open', [ShiftController::class, 'open']);
        Route::post('/shift/blind-close', [ShiftController::class, 'blindClose']);

        // 02-Catalog
        Route::prefix('catalog')->group(function () {
            Route::get('/products', [CatalogController::class, 'index']);
            Route::get('/products/{id}', [CatalogController::class, 'show']);
            Route::post('/products', [CatalogController::class, 'store']);
        });

        // 04-Procurement
        Route::prefix('procurement')->group(function () {
            Route::post('/po', [ProcurementController::class, 'storePo']);
            Route::post('/gr', [ProcurementController::class, 'storeGr']);
        });

        // 05-Sales
        Route::prefix('sales')->group(function () {
            Route::post('/checkout', [SalesController::class, 'checkout']);
            Route::post('/hold', [SalesController::class, 'holdOrder']);
            Route::get('/hold', [SalesController::class, 'getHoldOrders']);
        });

        // 06-Sync
        Route::prefix('sync')->group(function () {
            Route::get('/catalog', [SyncController::class, 'syncCatalog']);
            Route::post('/transactions', [SyncController::class, 'syncTransactions']);
        });



    });

    // ==========================================
    // ADMIN ROUTES (AUTH:SANCTUM & ROLE)
    // ==========================================
    Route::prefix('admin')->middleware(['auth:sanctum', 'role:superadmin,owner'])->group(function () {
        
        // 09-HR
        Route::prefix('hr')->group(function () {
            Route::apiResource('departments', DepartmentController::class);
            Route::apiResource('positions', PositionController::class);
            Route::apiResource('employees', EmployeeController::class);
        });

    });
});
