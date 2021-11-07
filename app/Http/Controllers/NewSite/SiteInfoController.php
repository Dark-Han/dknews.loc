<?php

namespace App\Http\Controllers\NewSite;
use App\Http\Controllers\Controller;
use App\Models\SiteInfo;
use App\Repositories\NewsPageRepository;

// Блок с самыми популярными новостями
// отправляется в представление через App\Http\View\Composers\SiteInfoComposer

class SiteInfoController extends Controller
{
    private $newPageRepository;

    public function __construct()
    {
        $this->newPageRepository=new NewsPageRepository();    
    }

    public function aboutAs()
    {
        $text=SiteInfo::where('site_info_type_id',1)->select('text')->firstOrFail()->text;
        $title='О нас';
        $pageTitle='О нас';
        $mostPopularNews=$this->newPageRepository->getMostPopularNewsOfCategory();
        return view('newSite.custom',compact('text','title','pageTitle','mostPopularNews'));
    }

    public function contacts()
    {
        $text=SiteInfo::where('site_info_type_id',4)->select('text')->firstOrFail()->text;
        $title='Контакты';
        $pageTitle='Контакты';
        $mostPopularNews=$this->newPageRepository->getMostPopularNewsOfCategory();
        return view('newSite.custom',compact('text','title','pageTitle','mostPopularNews'));
    }

    public function legalInformation()
    {
        $text=SiteInfo::where('site_info_type_id',3)->select('text')->firstOrFail()->text;
        $title='Правовая информация';
        $pageTitle='Правовая информация';
        $mostPopularNews=$this->newPageRepository->getMostPopularNewsOfCategory();
        return view('newSite.custom',compact('text','title','pageTitle','mostPopularNews'));
    }

    public function advertising()
    {
        $text=SiteInfo::where('site_info_type_id',2)->select('text')->firstOrFail()->text;
        $title='Реклама';
        $pageTitle='Реклама';
        $mostPopularNews=$this->newPageRepository->getMostPopularNewsOfCategory();
        return view('newSite.custom',compact('text','title','pageTitle','mostPopularNews'));
    }
}