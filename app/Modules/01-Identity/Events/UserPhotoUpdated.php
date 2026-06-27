<?php

namespace App\Modules\Identity\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class UserPhotoUpdated
{
    use Dispatchable, SerializesModels;

    public string $employeeId;
    public string $photoPath;

    public function __construct(string $employeeId, string $photoPath)
    {
        $this->employeeId = $employeeId;
        $this->photoPath = $photoPath;
    }
}
