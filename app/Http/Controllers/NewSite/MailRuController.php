<?php

namespace App\Http\Controllers\NewSite;

use App\Repositories\CategoryRepository;
use App\Repositories\IndexPageRepository;
use App\Services\MailRuJsonGenerator;
use App\Services\MailRuRssGenerator;
use Illuminate\Support\Facades\Storage;

class MailRuController{

    public function generateRss(CategoryRepository $categoryRepository, MailRuRssGenerator $rssGenerator){
        $news=$categoryRepository->getNewsForRss();
        $rss=$rssGenerator->createRss($news);
        Storage::put('rss/mail.xml',$rss);
    }

    public function generateJson(IndexPageRepository $indexPageRepository, MailRuJsonGenerator $jsonGenerator){
        $news=$indexPageRepository->getTopNews()->take(4);
        $data=$jsonGenerator->createDataForJson($news);
        Storage::put('json/mail.json',json_encode($data));
    }
    
}

?>