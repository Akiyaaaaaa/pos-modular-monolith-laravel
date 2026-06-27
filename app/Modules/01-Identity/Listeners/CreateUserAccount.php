<?php

namespace App\Modules\Identity\Listeners;

use App\Modules\HR\Events\EmployeeHired;
use App\Modules\Identity\Models\AuthUser;
use App\Modules\Identity\Models\AuthUserOutlet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CreateUserAccount
{
    public function handle(EmployeeHired $event): void
    {
        try {
            $userId = Str::ulid()->toString();
            
            AuthUser::create([
                'id' => $userId,
                'employee_id' => $event->employeeId,
                'email' => $event->email,
                'password' => Hash::make('password'),
                'pos_pin' => Hash::make('123456'),
                'is_active' => true,
                'force_change_credentials' => true,
            ]);

            AuthUserOutlet::create([
                'user_id' => $userId,
                'outlet_id' => $event->outletId,
            ]);

            Log::info("User account created successfully for employee: {$event->employeeId}");
        } catch (\Exception $e) {
            Log::error("Failed to create user account for employee: {$event->employeeId}. Error: " . $e->getMessage());
        }
    }
}
