<?php

namespace App\Http\View\Composers;

use App\Models\BannerWeb;
use App\Models\Language;
use App\Models\Link;
use App\Models\Newspaper;
use App\Repositories\LayoutRepository;
use App\Services\CategoryService;
use Illuminate\Support\Facades\App;
use Illuminate\View\View;

class LayoutComposer
{
    private $layoutRepository;

    public function __construct()
    {
        $this->layoutRepository=new LayoutRepository();
    }

    public function compose(View $view)
    {
        $languages = $this->layoutRepository->getLanguages();
        $firstBanner = BannerWeb::where('serial_number_id', 1)->first();
        $links = $this->layoutRepository->getLinks();
        $categories=$this->layoutRepository->getCategories();
        $parsedData=cache('indicesAndCurrencyAndWeatherParsedData');

        $view->with('locale',App::getLocale());
        $view->with('languages', $languages);
        $view->with('firstBanner', $firstBanner);
        $view->with('links', $links);
        $view->with('headerCategories', $categories);
        $view->with('parsedData', $parsedData);
    }
}