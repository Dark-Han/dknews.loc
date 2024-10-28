<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsTag extends Model
{
    protected $guarded = [];

    public function news(): BelongsTo
    {
        return $this->belongsTo('App\Models\News');
    }
}
