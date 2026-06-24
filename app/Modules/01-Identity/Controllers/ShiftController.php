<?php

namespace App\Modules\Identity\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\Identity\Requests\OpenShiftRequest;
use App\Modules\Identity\Services\ShiftService;
use App\Traits\ApiResponse;

class ShiftController extends Controller
{
    use ApiResponse;

    protected $shiftService;

    public function __construct(ShiftService $shiftService)
    {
        $this->shiftService = $shiftService;
    }

    public function open(OpenShiftRequest $request)
    {
        $data = $request->validated();
        
        $shift = $this->shiftService->openShift(
            $request->user(),
            $data['outlet_id'],
            $data['starting_cash']
        );

        return $this->successResponse('Shift opened successfully', $shift, 201);
    }
}
