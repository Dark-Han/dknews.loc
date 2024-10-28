<?php

namespace App\Http\Requests\V1\Author;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        if ($this->input('avatar') === 'null') {
            $this->request->remove('avatar');
        }
    }
    public function rules()
    {
        return [
            'full_name' => 'required|string|max:255',
            'avatar' => 'sometimes|image',
            'biography' => 'required|string|max:500',
            'education' => 'required|string|max:500',
            'certificates_and_awards' => 'required|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => 'Ф.И.О не заполнено!',
            'full_name.string' => 'Ф.И.О должен быть строкой!',
            'full_name.max' => 'Максимальная длинна Ф.И.О 255 символов!',

            'biography.required' => 'Биография не заполнена!',
            'biography.string' => 'Биография должна быть строкой!',
            'biography.max' => 'Максимальная длинна 255 символов!',

            'education.required' => 'Образование не заполнено!',
            'education.string' => 'Образование должно быть строкой!',
            'education.max' => 'Максимальная длинна 255 символов!',

            'certificates_and_awards.required' => '"Сертификаты и награды" не заполнено!',
            'certificates_and_awards.string' => '"Сертификаты и награды" должен быть строкой!',
            'certificates_and_awards.max' => 'Максимальная длинна 255 символов!',

            'avatar.image' => 'Не верный формат аватар',
        ];
    }

    public function authorize()
    {
        return true;
    }
}
