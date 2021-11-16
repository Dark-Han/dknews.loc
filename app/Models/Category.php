<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Cviebrock\EloquentSluggable\Sluggable;
use Cocur\Slugify\Slugify;

class Category extends Model
{
    use Sluggable;

    protected $guarded=[];
    public $timestamps = false;

    public function sluggable()
    {
        return [
            'slug_ru' => [
                'source' => 'name_ru'
            ],
            'slug_kz' => [
                'source' => 'name_kz'
            ],
            'slug_en' => [
                'source' => 'name_en'
            ],
            'slug_cn' => [
                'source' => 'name_cn'
            ]
        ];
    }

        /**
     * @param \Cocur\Slugify\Slugify $engine
     * @param string $attribute
     * @return \Cocur\Slugify\Slugify
     */
    public function customizeSlugEngine(Slugify $engine, string $attribute): Slugify
    {
        $engine->addRule('Ә', 'a');
        $engine->addRule('ә', 'a');

        $engine->addRule('Ғ', 'g');
        $engine->addRule('ғ', 'g');

        $engine->addRule('Қ', 'k');
        $engine->addRule('қ', 'k');

        $engine->addRule('Ң', 'n');
        $engine->addRule('ң', 'n');

        $engine->addRule('Ө', 'o');
        $engine->addRule('ө', 'o');

        $engine->addRule('Ұ', 'u');
        $engine->addRule('ұ', 'u');

        $engine->addRule('Ү', 'u');
        $engine->addRule('ү', 'u');

        $engine->addRule('Һ', 'h');
        $engine->addRule('һ', 'h');

        $engine->addRule('І', 'i');
        $engine->addRule('і', 'i');

        return $engine;
    }

    public function news(){
        return $this->hasMany('App\Models\News');
    }
}
