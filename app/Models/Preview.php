<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preview extends Model
{
    protected $table='news_preview';
    public $timestamps=false;
    protected $guarded=[];
}