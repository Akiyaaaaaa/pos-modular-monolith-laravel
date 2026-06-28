<?php

namespace App\Modules\HR\Services;

use App\Modules\HR\Models\HrEmployee;
use App\Exceptions\PosException;
use App\Modules\HR\Events\EmployeeHired;
use App\Modules\HR\Events\EmployeeRoleAssigned;
use Illuminate\Support\Facades\DB;

class EmployeeService
{
    public function getAllEmployees()
    {
        return HrEmployee::with(['position.department'])->get();
    }

    public function getEmployeeById(string $id)
    {
        $employee = HrEmployee::with(['position.department'])->find($id);
        if (!$employee) {
            throw new PosException(404, '09', '03', 'Employee not found');
        }
        return $employee;
    }

    public function createEmployee(array $data)
    {
        DB::beginTransaction();
        try {
            $employee = HrEmployee::create($data);

            if (isset($data['create_user_account']) && $data['create_user_account'] === true) {
                event(new EmployeeHired($employee->id, $employee->outlet_id, $data['email']));
                
                $employee->load('position');
                event(new EmployeeRoleAssigned($employee->id, $employee->position?->code));
            }

            DB::commit();
            return $employee;
        } catch (\Exception $e) {
            DB::rollBack();
            throw new PosException(500, '09', '04', 'Failed to create employee: ' . $e->getMessage());
        }
    }

    public function updateEmployee(string $id, array $data)
    {
        $employee = $this->getEmployeeById($id);
        $employee->update($data);
        
        if (isset($data['position_id'])) {
            $employee->load('position');
            event(new EmployeeRoleAssigned($employee->id, $employee->position?->code));
        }

        return $employee;
    }

    public function deleteEmployee(string $id)
    {
        $employee = $this->getEmployeeById($id);
        $employee->delete();
        return true;
    }
}
