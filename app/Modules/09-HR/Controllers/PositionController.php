<?php

namespace App\Modules\HR\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HR\Requests\StorePositionRequest;
use App\Modules\HR\Services\PositionService;
use App\Traits\ApiResponse;

class PositionController extends Controller
{
    use ApiResponse;

    protected PositionService $positionService;

    public function __construct(PositionService $positionService)
    {
        $this->positionService = $positionService;
    }

    public function index()
    {
        $positions = $this->positionService->getAllPositions();
        return $this->successResponse('Positions retrieved successfully', $positions);
    }

    public function show(string $id)
    {
        $position = $this->positionService->getPositionById($id);
        return $this->successResponse('Position retrieved successfully', $position);
    }

    public function store(StorePositionRequest $request)
    {
        $position = $this->positionService->createPosition($request->validated());
        return $this->successResponse('Position created successfully', $position, 201);
    }

    public function update(StorePositionRequest $request, string $id)
    {
        $position = $this->positionService->updatePosition($id, $request->validated());
        return $this->successResponse('Position updated successfully', $position);
    }

    public function destroy(string $id)
    {
        $this->positionService->deletePosition($id);
        return $this->successResponse('Position deleted successfully');
    }
}
