<?php

namespace App\Http\Requests\V1;

use Illuminate\Foundation\Http\FormRequest;

class RegisterRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name'=>'required|string',
            'email'=>'required|email',
            'password'=>'required|string|min:6|confirmed'
        ];
    }

    public function messages()
    {
        return [
            'email.email'=>'Не верный формат Email',
            'password.min'=>'Минимальная длина пароля должна состовлять 6 символов!',
            'password.confirmed'=>'Введённые пароли не совпадают'
        ];
    }

    public function authorize()
    {
        return true;
    }
}