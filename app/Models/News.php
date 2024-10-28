<?php

namespace App\Models;

use Cocur\Slugify\Slugify;
use Cviebrock\EloquentSluggable\Sluggable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class News extends Model
{
    use Sluggable;

    protected $table='news';
    protected $guarded=[];

    public function sluggable()
    {
        return [
            'slug' => [
                'source' => ['id','title']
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

    public function disposition()
    {
        return $this->belongsTo('App\Models\Disposition');
    }

    public function limit()
    {
        return $this->belongsTo('App\Models\Limit');
    }

    public function category()
    {
        return $this->belongsTo('App\Models\Category');
    }

    public function images(){
        return $this->hasMany('App\Models\NewsImage');
    }

    public function author(){
        return $this->belongsTo('App\Models\Author','author_id');
    }

    public function tags():HasMany
    {
        return $this->hasMany('App\Models\NewsTag');
    }
}
