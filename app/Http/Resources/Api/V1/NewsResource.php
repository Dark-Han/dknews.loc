<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Resources\Json\JsonResource;
use Jenssegers\Date\Date;

/**
 * Class NewsResource
 * @package App\Http\Resources\Api\V1
 */
class NewsResource extends JsonResource
{

    /**
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'text' => $this->text,
            'language_id' => $this->language_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'disposition' => new DispositionResource($this->whenLoaded('disposition')),
            'date_st' => $this->date_st,
            'date_st_str' => Date::parse($this->date_st)->format('j F Y (H:i)'),
            'date_en' => $this->date_en,
            'date_en_str' => Date::parse($this->date_en)->format('j F Y (H:i)'),
            'seen' => $this->seen,
            'must_seen' => $this->must_seen,
            'limit' => new LimitResource($this->whenLoaded('limit')),
            'foreverStr' => $this->forever ? 'Да' : 'Нет',
            'forever' => $this->forever,
            'cover1' => $this->cover1,
            'cover2' => $this->cover2,
            'cover_jpg' => $this->cover_jpg,
            'cover_initial' => $this->cover_initial,
            'cover_signature' => $this->cover_signature,
            'cover_signature_required' => $this->cover_signature_required,
            'author' => $this->author,
            'tags' => $this->whenLoaded('tags', function () {
                return $this->tags->pluck('tag')->implode(',');
            }),
        ];
    }
}
