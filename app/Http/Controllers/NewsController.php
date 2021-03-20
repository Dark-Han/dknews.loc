<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\News;
use App\Repositories\NewsPageRepository;
use App\Services\CategoryService;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;

class NewsController extends Controller
{

    private $newsPageRepository;

    public function __construct()
    {
        $this->newsPageRepository = new NewsPageRepository();
    }

    public function index(Request $request,CategoryService $categoryService)
    {
        $news=News::where('slug',$request->newsSlug)->first();
        $mostPopularNews = $this->newsPageRepository->getMostPopularNews();

        $category=$categoryService->getCategoryBySlug($request->categorySlug);

        return view('news',compact(
            'news'
            , 'category'
            , 'mostPopularNews'
        ));
    }
}