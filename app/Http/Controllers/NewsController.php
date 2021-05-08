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
        if (Session::has('newsWithCurrentSlug') AND Session::get('newsWithCurrentSlug') instanceof News) {
            $news = Session::get('newsWithCurrentSlug');
        } else {
            $newsId = $newsSlugParser->getIdFromSlug($request->newsSlug);
            $news = $newsPageRepository->getById($newsId);
            if ($news->category->slug !== $request->categorySlug OR $news->slug !== $request->newsSlug) {
                $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
                return redirect($route)->with('newsWithCurrentSlug', $news);
            }
        }

        $currentNewsLink='/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;

        $mostPopularNews = $newsPageRepository->getMostPopularNews();

        $category = $categoryService->getCategoryBySlug($request->categorySlug);

        return view('news', compact(
            'news'
            , 'category'
            , 'mostPopularNews'
            ,'currentNewsLink'
        ));
    }

    public function showNewsPageWithTrueSlug(Request $request)
    {

    }
}