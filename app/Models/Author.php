<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Author extends Model
{
    protected $guarded=[];

    public function position():BelongsTo
    {
        return $this->belongsTo(AuthorPosition::class,'position_id');
    }
}
