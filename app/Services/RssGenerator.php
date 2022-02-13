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
        $news=$this->repository->getNewsForRss();
        
        $rss['yandex']=$this->yandexRssGenerator->createRss($news);
        $rss['google']=$this->googleRssGenerator->createRss($news);

        Storage::put('rss/yandex.xml',$rss['yandex']);
        Storage::put('rss/google.xml',$rss['google']);
    }

}

?>