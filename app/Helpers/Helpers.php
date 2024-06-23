<?php

use App\Models\BannerWeb;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Jenssegers\Date\Date;

//Форматирование даты
function formatDate($newsDate)
{
    $formattedNewsDate=[
        'day'=>(int)date('d',strtotime($newsDate)),
        'month'=>(int)date('m',strtotime($newsDate)),
        'year'=>(int)date('Y',strtotime($newsDate))
    ];

    $currentDate=[
        'day'=>(int)date('d'),
        'month'=>(int)date('m'),
        'year'=>(int)date('Y')
    ];

    if($currentDate['year']>$formattedNewsDate['year']){
        return Date::parse($newsDate)->format('j F Y, H:i');
    }

    if($currentDate['day']===$formattedNewsDate['day']
        AND $currentDate['month']===$formattedNewsDate['month']
        AND $currentDate['year']===$formattedNewsDate['year']
        )
    {
        return trans('list.Сегодня').', '.date('H:i',strtotime($newsDate));
    }

    if($currentDate['month']>$formattedNewsDate['month']
        OR ($currentDate['day']>$formattedNewsDate['day']
            AND
            $currentDate['month']===$formattedNewsDate['month'])
    ){
        return Date::parse($newsDate)->format('j F, H:i');
    }
}

function showCover($path)
{
    if (strpos($path, 'http') !== false) {
        return $path;
    } else {
        return asset("storage/$path");
    }
}

function bannerBySerialNumber(int $serialNumber)
{
    $banners = cache()->remember('banners', now()->addMinutes(30), function () {
        $banners = BannerWeb::all();
        return $banners;
    });

    $banner = $banners
        ->where('disposition_id', 1)
        ->where('serial_number_id', $serialNumber)
        ->first();
    if (!empty($banner)) {
        if ($banner->limit_id === 1 OR $banner->limit_id === 3) {
            if ($banner->date_st > now() OR $banner->date_en < now()) {
                return;
            }
        }

        if ($banner->limit_id === 2 OR $banner->limit_id === 3) {
            if ($banner->seen > $banner->must_seen) {
                return;
            }
        }

        if (!boolval($banner->old)) {
            $banner->cover = asset("storage/" . $banner->cover);
        }

        return $banner;
    }
    return;
}

function categoryBlockIndexPageBanner($row, $col)
{
    if ($col === 3) {
        if ($row === 0) {
            return bannerBySerialNumber(3);
        }

        if ($row === 1) {
            return bannerBySerialNumber(4);
        }

        if ($row === 2) {
            return bannerBySerialNumber(5);
        }

        return false;
    }
}

function isIndexPage(){
    return Route::currentRouteName()==='indexPage';
}

function isCategoryPage(){
    return Route::currentRouteName()==='categoryPage';
}

function isNewsPage(){
    return Route::currentRouteName()==='newsPage';
}

function isSearchPage(){
    return Route::currentRouteName()==='searchPage';
}

function isJournalsPage(){
    return Route::currentRouteName()==='journalsPage';
}

function isNewspapersPage(){
    return Route::currentRouteName()==='newspapersPage';
}

function isSiteInfoPage(){
    $siteInfoPages=['aboutAsPage','contactsPage','advertisingPage'];
    return in_array(Route::currentRouteName(),$siteInfoPages);
}

function getTruncatedTextForMetaTags($text){
    if(strlen($text)>200){
        $text=preg_replace('/<em\b[^>]*>(.*?)<\/em>/i', '', $text);
        $text=preg_replace('/\s+?(\S+)?$/', '', mb_substr(strip_tags($text),0,200));
        $text=str_replace("\n",'',$text);
        return $text;
    }
    return $text;
}

function getTruncatedText($text){
    if(strlen($text)>150){
        $text=preg_replace('/<em\b[^>]*>(.*?)<\/em>/i', '', $text);
        $text=preg_replace('/\s+?(\S+)?$/', '', mb_substr(strip_tags($text),0,150));
        $text=str_replace("\n",'',$text);
        return $text;
    }
    return $text;
}

function truncateTextByLength($text,$length){
    if(strlen($text)>$length){
        $text=preg_replace('/<em\b[^>]*>(.*?)<\/em>/i', '', $text);
        $text=preg_replace('/\s+?(\S+)?$/', '', mb_substr(strip_tags($text),0,$length));
        $text=str_replace("\n",'',$text);
        return $text;
    }
    return $text;
}

function getOgLocaleForMetaTagsFor($locale){
    $ogLocales=[
        'ru'=>'ru_RU',
        'kz'=>'kz_KZ',
        'en'=>'en_EN',
        'cn'=>'cn_CN'
    ];

    return $ogLocales[$locale];
}

function getAdditionalClassForWrapClassDependingOnLocalization(){
    if(App::getLocale()==='ru'){
        return "rusite";
    }

    if(App::getLocale()==='kz'){
        return "kzsite";
    }

    if(App::getLocale()==='en'){
        return "ensite";
    }

    if(App::getLocale()==='cn'){
        return "cnsite";
    }
}

function increaseNewsSeenForNTimes($realSeen){
    return $realSeen*11;
}

?>
