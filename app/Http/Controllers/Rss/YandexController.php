<?php
namespace App\Http\Controllers\Rss;

use App\Repositories\CategoryRepository;
use App\Services\YandexRssGenerator;

class YandexController
{

    public function index(CategoryRepository $categoryRepository){
        $news=$categoryRepository->getNewsForYandexRss();
        $rssGenerator=new YandexRssGenerator($news);
        $rss=$rssGenerator->getRss();
        return response($rss)->header('Content-Type', 'text/xml');
    }

}

?>