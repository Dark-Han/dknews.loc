<?php

namespace App\Http\Requests\V1\Category;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCategoryRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'id'=>'required|integer',
            'name_ru'=>'nullable|string',
            'name_kz'=>'nullable|string',
            'name_en'=>'nullable|string',
            'name_cn'=>'nullable|string',
            'serial_number_web'=>'required|integer',
            'serial_number_mob'=>'required|integer',
            'cover'=>'required|string',
            'updatedCover'=>'sometimes|file|mimes:jpg,png,jpeg,gif,svg'
        ];
    }
}
