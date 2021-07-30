<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryPageController {

    public function getAllData(Request $request,CategoryService $categoryService){
        $data=$categoryService->getAllViewDataBySlug($request->categorySlug);
        return response()->json($data);
    }

}



?>