<?php

namespace App\Http\Requests\V1\News;

use Illuminate\Foundation\Http\FormRequest;

class CreateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'title' => 'required|string',
            'text' => 'required|string',
            'category_id' => 'required|integer',
            'cover' => 'required|array',
            'cover.*' => 'required|string',
            'cover_signature' => 'nullable',
            'language_id' => 'required|string',
            'disposition_id' => 'required|integer',
            'limit_id' => 'required|integer',
            'timestampSt.date' => 'required|date_format:Y-m-d',
            'timestampSt.time' => 'required|date_format:H:i',
            'timestampEn.date' => 'required|date_format:Y-m-d',
            'timestampEn.time' => 'required|date_format:H:i',
            'uploadedImages' => 'required|array',
            'uploadedImages.*.path' => 'required|string',
            'seen' => 'required|integer',
            'must_seen' => 'required|integer',
            'cover_signature_required' => 'required|boolean',
            'author_id' => 'nullable|integer',
            'tags' => 'sometimes|array'
        ];
    }

    public function authorize()
    {
        return true;
    }
}
