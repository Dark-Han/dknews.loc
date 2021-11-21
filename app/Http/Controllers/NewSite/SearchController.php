<?php

namespace App\Http\Controllers\NewSite;

use App\Repositories\SearchRepository;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class SearchController extends Controller
{
    public function index(Request $request, SearchRepository $searchRepository, CategoryService $categoryService)
    {
        $searched = $request->searched;
        $findedNews = $searchRepository->getNewsBy($searched);
        $topNews = $categoryService->getTopNewsBySlug('all');
        $categoriesWithMostPopularNews = collect($categoryService->getCategoriesWithMostPopularNews())->take(8);
        
        $title=trans('list.Поиск');

        return view('newSite.search', compact(
            'categoriesWithMostPopularNews'
            , 'findedNews'
            , 'searched'
            , 'topNews'
            , 'title'
        ));
    }

    public function getNewsByPage(Request $request, SearchRepository $searchRepository)
    {
        $categoryNews = $searchRepository->getNewsPerPageBy($request->searched, $request->page);
        $viewWithNews = view('categoryPagePaginateNews', compact('categoryNews'))->render();
        return response()->json([
            'view' => $viewWithNews
        ]);
    }
}