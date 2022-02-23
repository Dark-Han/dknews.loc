<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Storage;

class RssGenerator{

    private $repository;
    private $yandexRssGenerator;
    private $googleRssGenerator;

    public function __construct(
                                CategoryRepository $repository
                                ,YandexRssGenerator $yandexRssGenerator
                                ,GoogleRssGenerator $googleRssGenerator
                                )
    {
        $this->repository=$repository;
        $this->yandexRssGenerator=$yandexRssGenerator;
        $this->googleRssGenerator=$googleRssGenerator;
    }

    public function generate(){
        $googleNews=$this->repository->getNewsForRss();
        $yandexNews=$this->repository->getYandexRssNews();

        $rss['yandex']=$this->yandexRssGenerator->createRss($yandexNews);
        $rss['google']=$this->googleRssGenerator->createRss($googleNews);

        Storage::put('rss/yandex.xml',$rss['yandex']);
        Storage::put('rss/google.xml',$rss['google']);
    }

}

?>