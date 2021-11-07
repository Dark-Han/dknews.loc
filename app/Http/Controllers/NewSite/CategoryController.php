<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\CategoryService;
use App\Repositories\CategoryRepository;

class CategoryController extends Controller
{
    public function index(Request $request, CategoryService $categoryService){
        $viewData=$categoryService->getAllViewDataBySlug($request->categorySlug);

        $viewData['pageTitle']=$viewData['category']->name.' | DKNews';

        return view('newSite.category', $viewData);
    }

    public function getNewsByPage(Request $request){
        $categoryRepository=new CategoryRepository();
        $categoryNews=$categoryRepository->getNewsBySlugAndPerPageValue($request->categorySlug,$request->perPage,$request->page);
        $viewWithNews=view('newSite.categoryPagePaginateNews',compact('categoryNews'))->render();
        return response()->json([
            'view'=>$viewWithNews,
            'nextPage'=>$request->page+1
        ]);
    }
}
