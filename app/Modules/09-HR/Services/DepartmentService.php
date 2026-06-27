<?php

namespace App\Modules\HR\Services;

use App\Modules\HR\Models\HrDepartment;
use App\Exceptions\PosException;

class DepartmentService
{
    public function getAllDepartments()
    {
        return HrDepartment::all();
    }

    public function getDepartmentById(string $id)
    {
        $department = HrDepartment::find($id);
        if (!$department) {
            throw new PosException(404, '09', '01', 'Department not found');
        }
        return $department;
    }

    public function createDepartment(array $data)
    {
        return HrDepartment::create($data);
    }

    public function updateDepartment(string $id, array $data)
    {
        $department = $this->getDepartmentById($id);
        $department->update($data);
        return $department;
    }

    public function deleteDepartment(string $id)
    {
        $department = $this->getDepartmentById($id);
        $department->delete();
        return true;
    }
}
