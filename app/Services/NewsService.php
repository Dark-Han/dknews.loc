<?php

namespace App\Services;

use App\Repositories\NewsPageRepository;
use Illuminate\Support\Facades\Session;
use App;

class NewsService
{

    private $newsPageRepository;
    private $newsSlugParser;

    public function __construct()
    {
        $this->newsPageRepository = new NewsPageRepository();
        $this->newsSlugParser = new NewsSlugParser();
    }

    public function getAllViewDataBySlug(string $slug):array
    {
        if (Session::has('newsWithCurrentSlug') AND Session::get('newsWithCurrentSlug') instanceof News) {
            $data['innerNews'] = Session::get('newsWithCurrentSlug');
        }else{
            $newsId = $this->newsSlugParser->getIdFromSlug($slug);
            $data['innerNews'] = $this->newsPageRepository->getById($newsId);
        }

        $data['mostPopularNews'] = $this->newsPageRepository->getMostPopularNewsOfCategory($data['innerNews']->category->id);
        $data['currentNewsLink']='/' . App::getLocale() . '/' . $data['innerNews']->category->slug . '/' . $data['innerNews']->slug;
        return $data;
    }

}


?>