<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Services\AmpliferRssGenerator;
use Illuminate\Http\Request;

class AmpliferController extends Controller
{
    public function index(Request $request,CategoryRepository $categoryRepository)
    {
        if (!in_array($request->lng,['ru','kz','en','cn'])){
            return response()->json(['error'=>'По заданному языку новости не найдены!'],404);
        }
        $news=$categoryRepository->getAmpliferNewsBy($request->lng);
        $rssGenerator=new AmpliferRssGenerator($news);
        $rss=$rssGenerator->getRss();

        return response($rss)->header('Content-Type', 'text/xml');
    }
}