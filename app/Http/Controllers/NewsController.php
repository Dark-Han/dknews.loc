<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Repositories\NewsPageRepository;
use App\Services\CategoryService;
use App\Services\NewsSlugParser;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class NewsController extends Controller
{

    public function index(Request $request, CategoryService $categoryService, NewsPageRepository $newsPageRepository, NewsSlugParser $newsSlugParser)
    {
        if(Session::has('newsWithCurrentSlug') AND Session::get('newsWithCurrentSlug') instanceof News){
            $news = Session::get('newsWithCurrentSlug');
        }
        else if(Session::has('newsFromOldSiteLink')){
            $news = Session::get('newsFromOldSiteLink');
        }
        else {
            $newsId = $newsSlugParser->getIdFromSlug($request->newsSlug);
            $news = $newsPageRepository->getById($newsId);
            if ($news->category->slug !== $request->categorySlug OR $news->slug !== $request->newsSlug) {
                $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
                return redirect($route,301)->with('newsWithCurrentSlug', $news);
            }
        }

        $currentNewsLink='/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;

        $mostPopularNews = $newsPageRepository->getMostPopularNewsOfCategory($news->category->id);

        $category = $categoryService->getCategoryBySlug($request->categorySlug);

        $pageTitle=$news->title.' | DKNews';

        $innerNews=$news;

        return view('news', compact(
            'innerNews'
            , 'category'
            , 'mostPopularNews'
            ,'currentNewsLink'
            ,'pageTitle'
        ));
    }

    public function getScrolledNextNews(Request $request,NewsPageRepository $newsPageRepository){
        $news=$newsPageRepository->getNextNewsFrom($request->dateSt,$request->categoryId);
        $view=view('scrolledNextNews',compact('news'))->render();
        $link=asset(App::getLocale() . '/' . $news->category->slug . '/' . $news->slug);
        $title=$news->title;
        return response()->json(['view'=>$view,'link'=>$link,'title'=>$title]);
    }
}