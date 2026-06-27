<?php

namespace App\Modules\HR\Controllers;

use App\Http\Controllers\Controller;
use App\Modules\HR\Requests\StoreDepartmentRequest;
use App\Modules\HR\Services\DepartmentService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    use ApiResponse;

    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    public function index()
    {
        $departments = $this->departmentService->getAllDepartments();
        return $this->successResponse('Departments retrieved successfully', $departments);
    }

    public function show(string $id)
    {
        $department = $this->departmentService->getDepartmentById($id);
        return $this->successResponse('Department retrieved successfully', $department);
    }

    public function store(StoreDepartmentRequest $request)
    {
        $department = $this->departmentService->createDepartment($request->validated());
        return $this->successResponse('Department created successfully', $department, 201);
    }

    public function update(StoreDepartmentRequest $request, string $id)
    {
        $department = $this->departmentService->updateDepartment($id, $request->validated());
        return $this->successResponse('Department updated successfully', $department);
    }

    public function destroy(string $id)
    {
        $this->departmentService->deleteDepartment($id);
        return $this->successResponse('Department deleted successfully');
    }
}
