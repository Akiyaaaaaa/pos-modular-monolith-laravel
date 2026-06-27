<?php

namespace App\Modules\HR\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HR\Requests\StoreEmployeeRequest;
use App\Modules\HR\Services\EmployeeService;
use App\Traits\ApiResponse;

class EmployeeController extends Controller
{
    use ApiResponse;

    protected EmployeeService $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $employees = $this->employeeService->getAllEmployees();
        return $this->successResponse('Employees retrieved successfully', $employees);
    }

    public function show(string $id)
    {
        $employee = $this->employeeService->getEmployeeById($id);
        return $this->successResponse('Employee retrieved successfully', $employee);
    }

    public function store(StoreEmployeeRequest $request)
    {
        $employee = $this->employeeService->createEmployee($request->validated());
        return $this->successResponse('Employee created successfully', $employee, 201);
    }

    public function update(StoreEmployeeRequest $request, string $id)
    {
        $employee = $this->employeeService->updateEmployee($id, $request->validated());
        return $this->successResponse('Employee updated successfully', $employee);
    }

    public function destroy(string $id)
    {
        $this->employeeService->deleteEmployee($id);
        return $this->successResponse('Employee deleted successfully');
    }
}
