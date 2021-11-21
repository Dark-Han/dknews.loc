<?php

namespace App\Services;

use App\Repositories\NewsPageRepository;
use Illuminate\Support\Facades\Session;
use App;
use App\Repositories\IndexPageRepository;

class NewsService
{

    private $newsPageRepository;
    private $newsSlugParser;
    private $newsTextHandler;
    private $indexPageRepository;

    public function __construct()
    {
        $this->newsPageRepository = new NewsPageRepository();
        $this->newsSlugParser = new NewsSlugParser();
        $this->newsTextHandler=new NewsTextHandler();
        $this->indexPageRepository=new IndexPageRepository();
    }

    public function getAllViewDataBySlug(string $slug):array
    {
        if (Session::has('newsWithCurrentSlug') AND Session::get('newsWithCurrentSlug') instanceof News) {
            $data['innerNews'] = Session::get('newsWithCurrentSlug');
        }else{
            $data['innerNews'] = $this->getNewsBySlug($slug);
        }

        $data['mostPopularNews'] = $this->newsPageRepository->getMostPopularNewsOfCategory($data['innerNews']->category->id);
        // $data['readNowNews']=$this->indexPageRepository->getTopNews();

        $data['currentNewsLink']='/' . App::getLocale() . '/' . $data['innerNews']->category->slug . '/' . $data['innerNews']->slug;
        return $data;
    }

    public function getNewsBySlug($slug){
        $newsId = $this->newsSlugParser->getIdFromSlug($slug);
        $news=$this->newsPageRepository->getById($newsId);
        if(is_null($news->text_without_cover)){
            $text=$this->newsTextHandler->deleteCoverFromText($news->text);
            $text=$this->newsTextHandler->deleteEmptyHtmlTags($text);
            $text=$this->newsTextHandler->addLazyLoadingTagForAllImages($text);
            $news->text_without_cover=$text;
            $news->save();
        }
        $news->text_without_cover = $this->newsTextHandler->addBannerAfterFirstParagraph($news->text_without_cover);
        return $news;
    }

}


?>