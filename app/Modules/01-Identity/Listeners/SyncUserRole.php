<?php

namespace App\Modules\Identity\Listeners;

use App\Modules\HR\Events\EmployeeRoleAssigned;
use App\Modules\Identity\Models\AuthUser;

class SyncUserRole
{
    /**
     * Handle the event.
     */
    public function handle(EmployeeRoleAssigned $event): void
    {
        AuthUser::where('employee_id', $event->employeeId)
            ->update(['role_code' => $event->roleCode]);
    }
}
