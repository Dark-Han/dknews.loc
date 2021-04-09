<?php

namespace App\Http\Controllers;

use App\Repositories\SearchRepository;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function index(Request $request, SearchRepository $searchRepository, CategoryService $categoryService)
    {
        $searched = $request->searched;
        $findedNews = $searchRepository->getNewsBy($searched);
        $topNews = $categoryService->getTopNewsBySlug('all');
        $categoriesWithMostPopularNews = collect($categoryService->getCategoriesWithMostPopularNews())->take(8);

        return view('search', compact(
            'categoriesWithMostPopularNews'
            , 'findedNews'
            , 'searched'
            , 'topNews'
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