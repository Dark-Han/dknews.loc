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
        $searched = $request->param;
        $findedNews = $searchRepository->getNewsBy($searched);
        $topNews = $categoryService->getTopNewsBySlug('all');

        $title=trans('list.Поиск');

        return view('newSite.search', compact(
            'findedNews'
            , 'searched'
            , 'topNews'
            , 'title'
        ));
    }

    public function gindex(Request $request, CategoryService $categoryService)
    {
        $searched = $request->q;
        $topNews = $categoryService->getTopNewsBySlug('all');

        $title=trans('list.Поиск');

        return view('newSite.gsearch', compact(
             'searched'
            , 'topNews'
            , 'title'
        ));
    }

    public function getNewsByPage(Request $request, SearchRepository $searchRepository)
    {
        $categoryNews = $searchRepository->getNewsPerPageBy($request->searched, $request->page);
        $viewWithNews = view('newSite.categoryPagePaginateNews', compact('categoryNews'))->render();
        return response()->json([
            'view' => $viewWithNews
        ]);
    }
}
