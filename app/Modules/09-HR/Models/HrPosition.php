<?php

namespace App\Modules\HR\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class HrPosition extends Model
{
    use HasUlids;

    protected $table = 'hr_positions';

    protected $fillable = [
        'department_id',
        'code',
        'title',
        'description',
    ];

    public function department()
    {
        return $this->belongsTo(HrDepartment::class, 'department_id');
    }

    public function employees()
    {
        return $this->hasMany(HrEmployee::class, 'position_id');
    }
}
