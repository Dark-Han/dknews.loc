<?php

namespace App\Http\Controllers;

use App\Repositories\CategoryRepository;
use App\Services\CategoryService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CategoryController extends Controller
{
    public function index(Request $request, CategoryService $categoryService)
    {
        $viewData=$categoryService->getAllViewDataBySlug($request->categorySlug);

        $viewData['pageTitle']=$viewData['category']->name.' | DKNews';

        return view('category', $viewData);
    }

    public function getNewsByPage(Request $request){
        $categoryRepository=new CategoryRepository();
        $categoryNews=$categoryRepository->getNewsBySlugAndPerPageValue($request->categorySlug,$request->perPage,$request->page);
        $viewWithNews=view('categoryPagePaginateNews',compact('categoryNews'))->render();
        return response()->json([
            'view'=>$viewWithNews,
            'nextPage'=>$request->page+1
        ]);
    }
}