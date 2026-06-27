<?php

namespace App\Modules\HR\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreDepartmentRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'code' => 'required|string|max:50|unique:hr_departments,code,' . $id,
            'name' => 'required|string|max:100',
            'description' => 'nullable|string',
        ];
    }
}
