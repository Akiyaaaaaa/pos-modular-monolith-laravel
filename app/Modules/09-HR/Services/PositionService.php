<?php

namespace App\Modules\HR\Services;

use App\Modules\HR\Models\HrPosition;
use App\Exceptions\PosException;

class PositionService
{
    public function getAllPositions()
    {
        return HrPosition::with('department')->get();
    }

    public function getPositionById(string $id)
    {
        $position = HrPosition::with('department')->find($id);
        if (!$position) {
            throw new PosException(404, '09', '02', 'Position not found');
        }
        return $position;
    }

    public function createPosition(array $data)
    {
        return HrPosition::create($data);
    }

    public function updatePosition(string $id, array $data)
    {
        $position = $this->getPositionById($id);
        $position->update($data);
        return $position;
    }

    public function deletePosition(string $id)
    {
        $position = $this->getPositionById($id);
        $position->delete();
        return true;
    }
}
