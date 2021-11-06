<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use App\Repositories\NewsPageRepository;
use App\Services\NewsService;
use App\Services\NewsSlugParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class NewsController extends Controller
{
    public function index(Request $request, NewsService $newsService, NewsPageRepository $newsPageRepository, NewsSlugParser $newsSlugParser)
    {
        if(Session::has('newsFromOldSiteLink')){
            $news = Session::get('newsFromOldSiteLink');
        }
        
        if(Session::has('newsWithCurrentSlug')===false){
            $news = $newsService->getNewsBySlug($request->newsSlug);
            if ($news->category->slug !== $request->categorySlug OR $news->slug !== $request->newsSlug) {
                $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
                return redirect($route,301)->with('newsWithCurrentSlug', $news);
            }
        }

        $data=$newsService->getAllViewDataBySlug($request->newsSlug);

        $data['pageTitle']=$news->title.' | DKNews';
        
        return view('newSite.fullstory', $data);
    }
}
