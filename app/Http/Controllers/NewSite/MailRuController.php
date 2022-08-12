<?php

namespace App\Http\Controllers\NewSite;

use App\Repositories\CategoryRepository;
use App\Services\MailRuRssGenerator;

class MailRuController{

    public function generateRss(CategoryRepository $categoryRepository, MailRuRssGenerator $rssGenerator){
        $news=$categoryRepository->getNewsForRss();
        $rss=$rssGenerator->createRss($news);
        return response($rss)->header('Content-Type', 'text/xml');
    }

    public function generateJson(CategoryRepository $categoryRepository){

    }
    
}

?>