<?php

namespace App\Modules\HR\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreEmployeeRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'outlet_id' => 'required|exists:core_outlets,id',
            'position_id' => 'required|exists:hr_positions,id',
            'employee_code' => 'required|string|max:50|unique:hr_employees,employee_code,' . $id,
            'full_name' => 'required|string|max:150',
            'phone_number' => 'nullable|string|max:50',
            'address' => 'nullable|string',
            'date_of_birth' => 'nullable|date',
            'hire_date' => 'nullable|date',
            'create_user_account' => 'nullable|boolean',
            'email' => 'required_if:create_user_account,true|email|unique:auth_users,email',
        ];
    }
}
