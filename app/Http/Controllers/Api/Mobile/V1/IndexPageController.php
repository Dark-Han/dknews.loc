<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Http\Controllers\Controller;
use App\Services\IndexPageService;
use Illuminate\Http\Request;

class IndexPageController extends Controller
{
    public function getAllData(Request $request,IndexPageService $indexPageService){
        $data=$indexPageService->getAllViewData();
        return response()->json($data);
    }
}
