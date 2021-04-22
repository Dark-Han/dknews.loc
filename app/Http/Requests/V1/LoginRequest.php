<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function rules()
    {
        return [
            'email'=>'required|email',
            'password'=>'required'
        ];
    }

    public function messages()
    {
        return [
            'email.required'=>'Email не заполнен!',
            'email.email'=>'Не верный формат Email!',
            'password'=>'Пароль не заполнен!'
        ];
    }

    public function authorize()
    {
        return true;
    }
}