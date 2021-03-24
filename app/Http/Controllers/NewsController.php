<?php

namespace App\Http\Controllers;

use App\Repositories\NewsPageRepository;
use App\Services\CategoryService;
use App\Services\NewsSlugParser;
use Illuminate\Http\Request;

class NewsController extends Controller
{

    public function index(Request $request, CategoryService $categoryService,NewsPageRepository $newsPageRepository,NewsSlugParser $newsSlugParser)
    {
        $newsId=$newsSlugParser->getIdFromSlug($request->newsSlug);
        $news = $newsPageRepository->getById($newsId);

        $mostPopularNews = $newsPageRepository->getMostPopularNews();

        $category=$categoryService->getCategoryBySlug($request->categorySlug);

        return view('news',compact(
            'news'
            , 'category'
            , 'mostPopularNews'
        ));
    }
}