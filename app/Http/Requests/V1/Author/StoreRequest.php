<?php

namespace App\Http\Requests\V1\Author;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    protected function prepareForValidation()
    {
        $avatar = $this->avatar;
        if ($avatar === 'null'){
            $avatar=null;
        }
        $this->merge([
            'avatar' => $avatar
        ]);
    }

    public function rules()
    {
        return [
            'full_name' => 'nullable|string|max:255',
            'avatar' => 'nullable|image',
            'position_id' => 'nullable|integer',
            'biography' => 'nullable|string|max:500',
            'education' => 'nullable|string|max:500',
            'certificates_and_awards' => 'nullable|string|max:500',
        ];
    }

    public function messages()
    {
        return [
            'full_name.string' => 'Ф.И.О должен быть строкой!',
            'full_name.max' => 'Максимальная длинна Ф.И.О 255 символов!',

            'biography.string' => 'Биография должна быть строкой!',
            'biography.max' => 'Максимальная длинна 255 символов!',

            'education.string' => 'Образование должно быть строкой!',
            'education.max' => 'Максимальная длинна 255 символов!',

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
