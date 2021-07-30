<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Services\NewsService;
use Illuminate\Http\Request;

class NewsPageController {

    public function getAllData(Request $request,NewsService $newsService){
        $data=$newsService->getAllViewDataBySlug($request->newsSlug);
        return response()->json($data);
    }

}



?>