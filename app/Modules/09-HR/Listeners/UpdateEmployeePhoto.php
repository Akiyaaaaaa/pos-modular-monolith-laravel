<?php

namespace App\Modules\HR\Listeners;

use App\Modules\Identity\Events\UserPhotoUpdated;
use App\Modules\HR\Models\HrEmployee;
use Illuminate\Support\Facades\Log;

class UpdateEmployeePhoto
{
    public function handle(UserPhotoUpdated $event): void
    {
        $employee = HrEmployee::find($event->employeeId);
        
        if ($employee) {
            $employee->photo_url = $event->photoPath;
            $employee->save();
        } else {
            Log::warning("Employee with ID {$event->employeeId} not found when updating photo.");
        }
    }
}
