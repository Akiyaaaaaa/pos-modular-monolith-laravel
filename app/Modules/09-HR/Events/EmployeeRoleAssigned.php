<?php

namespace App\Modules\HR\Events;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeRoleAssigned
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public string $employeeId;
    public ?string $roleCode;

    /**
     * Create a new event instance.
     */
    public function __construct(string $employeeId, ?string $roleCode)
    {
        $this->employeeId = $employeeId;
        $this->roleCode = $roleCode;
    }
}
