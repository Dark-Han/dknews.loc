<?php

namespace App\Http\Requests\V1\Newspaper;

use Illuminate\Foundation\Http\FormRequest;

class StoreRequest extends FormRequest
{
    public function rules()
    {
        return [
            'name'=>'required|string',
            'for_all_time_serial_number'=>'required|string',
            'for_year_serial_number'=>'required|string',
            'release_date'=>'required|date',
            'cover'=>'required|file|mimes:jpg,png,jpeg,gif,svg',
            'newspaper'=>'required|file|mimes:pdf'
        ];
    }

    public function messages()
    {
        return [
            'newspaper.required'=>'Загрузите газету!',
            'newspaper.file'=>'Газета должна быть файлом!',
            'newspaper.mimes'=>'Газета должна быть в pdf формате!'
        ];
    }
    public function authorize()
    {
        return true;
    }
}
