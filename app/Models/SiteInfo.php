<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\SiteInfoType;

class SiteInfo extends Model
{
    protected $table='site_info';
    public $timestamps=false;

    protected $guarded=[];

    public function siteInfoType(){
        return $this->belongsTo('App\Models\SiteInfoType');
    }
}