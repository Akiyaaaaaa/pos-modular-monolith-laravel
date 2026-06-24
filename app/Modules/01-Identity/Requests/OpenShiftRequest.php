<?php

namespace App\Modules\Identity\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OpenShiftRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'outlet_id' => 'required|string',
            'starting_cash' => 'required|numeric|min:0',
        ];
    }
}
