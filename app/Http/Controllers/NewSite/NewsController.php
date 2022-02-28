<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Repositories\NewsPageRepository;
use App\Services\NewsService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Storage;

class NewsController extends Controller
{
    public function index(Request $request, NewsService $newsService)
    {
        $data=$newsService->getAllViewDataBySlug($request->newsSlug);

        $news=$data['innerNews'];

        if ($news->category->slug !== $request->categorySlug OR $news->slug !== $request->newsSlug) {
            $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
            return redirect($route,301)->with('newsWithCurrentSlug', $news);
        }

        $data['pageTitle']=$news->title.' | DKNews';
        
        return view('newSite.fullstory', $data);
    }

    public function writeMostPopularNewsToJsonFile(NewsPageRepository $newsPageRepository){
        $locales=['ru','kz','en','cn'];
        foreach($locales as $locale){
            $news=$newsPageRepository->getMostPopularNewsLinksDependingOn(24,$locale);
            Storage::put("/nextNews/$locale.json",$news);
        }
    }
}
