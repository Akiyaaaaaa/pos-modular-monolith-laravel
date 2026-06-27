<?php

namespace App\Modules\HR\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class HrEmployee extends Model
{
    use HasUlids;

    protected $table = 'hr_employees';

    protected $fillable = [
        'outlet_id',
        'position_id',
        'employee_code',
        'full_name',
        'phone_number',
        'address',
        'date_of_birth',
        'hire_date',
        'photo_url',
    ];

    public function position()
    {
        return $this->belongsTo(HrPosition::class, 'position_id');
    }
}
