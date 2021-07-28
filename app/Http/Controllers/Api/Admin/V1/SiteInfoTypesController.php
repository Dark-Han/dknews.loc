<?php

namespace App\Http\Controllers\Api\Admin\V1;

use App\Http\Controllers\Controller;
use App\Models\SiteInfoType;

class SiteInfoTypesController extends Controller
{
    public function index()
    {
        $types=SiteInfoType::all();
        return response()->json(compact('types'));
    }
}