<?php

namespace App\Modules\HR\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePositionRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        $id = $this->route('id');

        return [
            'department_id' => 'required|exists:hr_departments,id',
            'code' => 'required|string|max:50|unique:hr_positions,code,' . $id,
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
        ];
    }
}
