<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request, CategoryService $categoryService)
    {
        $category = $categoryService->getCategoryBySlug($request->categorySlug);
        if (is_null($category)){
            abort(404);
        }
        $categoryNews = $categoryService->getNewsBySlug($request->categorySlug);
        $categoryTopNews=$categoryService->getTopNewsBySlug($request->categorySlug);
        $categoriesWithMostPopularNews=collect($categoryService->getCategoriesWithMostPopularNews())->take(8);

        $pageTitle=$category->name.' | DKNews';

        return view('category', compact(
            'categoryNews'
            , 'category'
            ,'categoryTopNews'
            ,'categoriesWithMostPopularNews'
            ,'pageTitle'
        ));
    }

    public function getNewsByPage(Request $request){
        $categoryRepository=new CategoryRepository();
        $categoryNews=$categoryRepository->getNewsBySlugAndPerPageValue($request->categorySlug,$request->perPage,$request->page);
        $viewWithNews=view('categoryPagePaginateNews',compact('categoryNews'))->render();
        return response()->json([
            'view'=>$viewWithNews
        ]);
    }
}