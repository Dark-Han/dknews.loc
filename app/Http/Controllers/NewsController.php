<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use App\Repositories\NewsPageRepository;
use App\Services\CategoryService;
use App\Services\NewsSlugParser;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;

class NewsController extends Controller
{

    private $newsPageRepository;

    public function __construct()
    {
        $this->newsPageRepository = new NewsPageRepository();
    }

    public function index(Request $request,CategoryService $categoryService,NewsSlugParser $newsSlugParser)
    {
        $newsId=$newsSlugParser->getIdFromSlug($request->newsSlug);
        $news=News::where('id',$newsId)->firstOrFail();
        $mostPopularNews = $this->newsPageRepository->getMostPopularNews();

        $category=$categoryService->getCategoryBySlug($request->categorySlug);

        return view('news',compact(
            'news'
            , 'category'
            , 'mostPopularNews'
        ));
    }
}