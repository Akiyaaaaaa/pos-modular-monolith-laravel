<?php

namespace App\Modules\HR\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class HrDepartment extends Model
{
    use HasUlids;

    protected $table = 'hr_departments';

    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function positions()
    {
        return $this->hasMany(HrPosition::class, 'department_id');
    }
}
