<?php

namespace App\Services;

use App\Repositories\CategoryRepository;
use Illuminate\Support\Facades\Storage;

class RssGenerator{

    private $repository;
    private $yandexRssGenerator;
    private $googleRssGenerator;
    private $mailRuRssGenerator;

    public function __construct(
                                CategoryRepository $repository
                                ,YandexRssGenerator $yandexRssGenerator
                                ,GoogleRssGenerator $googleRssGenerator
                                ,MailRuRssGenerator $mailRuRssGenerator
                                )
    {
        $this->repository=$repository;
        $this->yandexRssGenerator=$yandexRssGenerator;
        $this->googleRssGenerator=$googleRssGenerator;
        $this->mailRuRssGenerator=$mailRuRssGenerator;
    }

    public function generate(){
        $lastNews=$this->repository->getNewsForRss();
        $yandexNews=$this->repository->getYandexRssNews();

        $rss['yandex']=$this->yandexRssGenerator->createRss($yandexNews);

        $rss['google']=$this->googleRssGenerator->createRss($lastNews);
        $rss['mailRu']=$this->mailRuRssGenerator->createRss($lastNews);

        Storage::put('rss/yandex.xml',$rss['yandex']);
        Storage::put('rss/google.xml',$rss['google']);
        Storage::put('rss/mail.xml',$rss['mailRu']);
    }

}

?>