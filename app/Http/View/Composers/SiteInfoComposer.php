<?php

namespace App\Http\View\Composers;

use App\Repositories\SiteInfoPageRepository;
use Illuminate\View\View;
use Illuminate\Support\Facades\App;

class SiteInfoComposer
{
    private $siteInfoPageRepository;

    public function __construct()
    {
        $this->siteInfoPageRepository = new SiteInfoPageRepository();
    }

    public function compose(View $view)
    {
        $mostPopularNews = cache()->remember("siteInfoMostPopularNews" . App::getLocale(),
            now()->addMinutes(120),
            function () {
                $mostPopularNews = $this->siteInfoPageRepository->getMostPopularNews();
                return $mostPopularNews;
            });
        $view->with('mostPopularNews', $mostPopularNews);
    }
}