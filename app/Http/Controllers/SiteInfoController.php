<?php

namespace App\Http\Controllers;

use App\Models\SiteInfo;

// Блок с самыми популярными новостями
// отправляется в представление через App\Http\View\Composers\SiteInfoComposer

class SiteInfoController extends Controller
{
    public function aboutAs()
    {
        $text=SiteInfo::where('site_info_type_id',1)->select('text')->firstOrFail()->text;
        $title='О нас';
        $pageTitle='О нас';
        return view('siteInfo',compact('text','title','pageTitle'));
    }

    public function contacts()
    {
        $text=SiteInfo::where('site_info_type_id',4)->select('text')->firstOrFail()->text;
        $title='Контакты';
        $pageTitle='Контакты';
        return view('siteInfo',compact('text','title','pageTitle'));
    }

    public function legalInformation()
    {
        $text=SiteInfo::where('site_info_type_id',3)->select('text')->firstOrFail()->text;
        $title='Правовая информация';
        $pageTitle='Правовая информация';
        return view('siteInfo',compact('text','title','pageTitle'));
    }

    public function advertising()
    {
        $text=SiteInfo::where('site_info_type_id',2)->select('text')->firstOrFail()->text;
        $title='Реклама';
        $pageTitle='Реклама';
        return view('siteInfo',compact('text','title','pageTitle'));
    }
}