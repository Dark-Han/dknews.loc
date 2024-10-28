<?php

namespace App\Http\Requests\V1\News;

use Illuminate\Foundation\Http\FormRequest;

class UpdateRequest extends FormRequest
{
    public function rules()
    {
        return [
            'title' => 'required|string',
            'text' => 'required|string',
            'category_id' => 'required|integer',
            'cover' => 'required|array',
            'cover.large' => 'required|string',
            'cover.small' => 'required|string',
            'cover.cover_jpg' => 'nullable|string',
            'cover_signature' => 'nullable',
            'disposition_id' => 'required|integer',
            'language_id' => 'required|string',
            'limit_id' => 'required|integer',
            'timestampSt.date' => 'required|date_format:Y-m-d',
            'timestampSt.time' => 'required|date_format:H:i',
            'timestampEn.date' => 'required|date_format:Y-m-d',
            'timestampEn.time' => 'required|date_format:H:i',
            'uploadedImages' => 'present|array',
            'uploadedImages.*.path' => 'sometimes|required|string',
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
