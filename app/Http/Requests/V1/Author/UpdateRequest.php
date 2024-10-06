<?php

namespace App\Http\Requests\V1\Author;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'full_name' => 'required|string|max:255',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Ф.И.О не заполнено!',
            'full_name.string' => 'Ф.И.О должен быть строкой!',
            'full_name.max' => 'Максимальная длинна Ф.И.О 255 символов!'
        ];
    }

    public function authorize()
    {
        return true;
    }
}
