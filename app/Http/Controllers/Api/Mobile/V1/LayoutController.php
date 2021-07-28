<?php

namespace App\Http\Controllers\Api\Mobile\V1;

use App\Services\LayoutService;

class LayoutController {

    private $layoutService;

    public function __construct()
    {
        $this->layoutService=new LayoutService();
    }

    public function getAllData(){
        $data=$this->layoutService->getAllData();
        return response()->json($data);
    }

}

?>