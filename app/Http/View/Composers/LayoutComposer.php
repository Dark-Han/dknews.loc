<?php

namespace App\Http\View\Composers;

use App\Services\LayoutService;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class LayoutComposer
{
    private $layoutService;

    public function __construct()
    {
        $this->layoutService=new LayoutService();
    }

    public function compose(View $view)
    {
        $data=$this->layoutService->getAllData();
        $view->with('locale',App::getLocale());
        $view->with('languages', $data['languages']);
        $view->with('links', $data['links']);
        $view->with('headerCategories', $data['categories']);
        $view->with('parsedData', $data['parsedData']);
        $view->with('readInIssueLink',$data['readInIssueLink']);
        $view->with('lastNewspaperLink',$data['lastNewspaperLink']);
    }
}
