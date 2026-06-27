<?php

namespace App\Modules\HR\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EmployeeHired
{
    use Dispatchable, SerializesModels;

    public string $employeeId;
    public string $outletId;
    public string $email;

    public function __construct(string $employeeId, string $outletId, string $email)
    {
        $this->employeeId = $employeeId;
        $this->outletId = $outletId;
        $this->email = $email;
    }
}
