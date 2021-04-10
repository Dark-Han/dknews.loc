<?php

namespace App\Http\Controllers;

use App\Models\BannerWeb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BannerController extends Controller
{
    public function click(Request $request)
    {
        $id=$request->id;
        DB::update("UPDATE banners_web SET seen=seen+1 WHERE id=$id");
        return response()->json([],200);
    }
}