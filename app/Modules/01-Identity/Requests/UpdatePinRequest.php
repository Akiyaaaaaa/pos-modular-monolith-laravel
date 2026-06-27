<?php

namespace App\Modules\Identity\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePinRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'current_pin' => 'required|string',
            'new_pin' => 'required|string|min:6|confirmed',
        ];
    }
}
