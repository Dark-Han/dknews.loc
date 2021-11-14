<?php

use App\Http\Middleware\Localization;
use Illuminate\Support\Facades\Route;

Route::middleware([Localization::class])->group(function () {
    Route::get('/new/index/{localization?}','NewSite\IndexController@index')->name('indexPage');
    Route::get('/new/about-us','NewSite\SiteInfoController@aboutAs')->name('aboutAsPage');
    Route::get('/new/contacts','NewSite\SiteInfoController@contacts')->name('contactsPage');
    Route::get('/new/advertising','NewSite\SiteInfoController@advertising')->name('advertisingPage');

    Route::get('/new/search/getNewsByPage','NewSite\SearchController@getNewsByPage');
    Route::get('/new/search/{searched?}','NewSite\SearchController@index')->name('searchPage');

    Route::get('/new/{localization}/newspapers-archive', 'NewSite\NewspapersController@index')->name('newspapersPage');
    Route::get('/new/{localization}/newspapers-archive/{forAllTimeSerialNumber}/{forYearSerialNumber}', 'NewSite\NewspapersController@showSelectedNewspaper');

    Route::get('/new/{localization}/journals/{type}','NewSite\JournalsController@index')->name('journalsPage');
    Route::get('/new/{localization}/journals/{type}/{forAllTimeSerialNumber}/{forYearSerialNumber}','NewSite\JournalsController@showSelectedJournal');
    //получение новостей по странично
    Route::get('/new/category/getNewsByPage','NewSite\CategoryController@getNewsByPage');
    Route::get('/new/{localization}/{categorySlug}','NewSite\CategoryController@index')->name('categoryPage');


    Route::get('/new/{localization}/{categorySlug}/{newsSlug}','NewSite\NewsController@index')->name('newsPage');
});




//Админка
Route::get('/login','AuthController@login')->name('login');
Route::get('/register','AuthController@register');

Route::get('/admin', 'Admin\MainController@index')->middleware('auth:api');
Route::get('/admin/{any}', 'Admin\MainController@index')->where('any', '.*')->middleware('auth:api');

Route::get('/search/getNewsByPage','SearchController@getNewsByPage');
Route::get('/search/{searched?}','SearchController@index');

Route::get('/banner/click', 'BannerController@click');

Route::get('/china_dayli/parse','ChinaDayliController@parse');
Route::get('/china_dayli/get_parsed_news','ChinaDayliController@getParsedNews');
Route::get('/china-daily/rss-news','ChinaDayliController@getRss');

//парсеры
// Route::get('/parse','ParserController@parse');
Route::get('/parse-weather','ParserController@parseWeather');
Route::get('/parse-stock-indices','ParserController@parseStockIndices');
Route::get('/parse-currency','ParserController@parseCurrency');
Route::get('/parse-oil','ParserController@parseOil');
Route::get('/parse-gold','ParserController@parseGold');

//архивные новости
Route::get('/archive/{date}','ArchiveNewsController@index');

//получение новостей по странично
Route::get('/category/getNewsByPage','CategoryController@getNewsByPage');

//
Route::get('/not-russian-news','NotRussianNewsController@index');

//Трансфер данных со сторого сайта
Route::get('/transfer','RealDataTransferController@transfer');

//
Route::get('/scrolledNextNews','NewsController@getScrolledNextNews');

//
Route::get('/about-us','SiteInfoController@aboutAs');
Route::get('/contacts','SiteInfoController@contacts');
Route::get('/legal-information','SiteInfoController@legalInformation');
Route::get('/advertising','SiteInfoController@advertising');

//предпросмотр
Route::post('/preview/store','PreviewController@store');
Route::get('/preview/{id}','PreviewController@index');

Route::get('/amplifer','AmpliferController@index');

//Фронт
Route::middleware([Localization::class])->group(function () {
    Route::get('/last-newspaper/{id}','NewspapersController@showLastNewspaper');

    Route::get('/{localization?}', 'IndexController@index');
    Route::get('/{localization}/newspapers-archive', 'NewspapersController@index');
    Route::get('/{localization}/newspapers-archive/{forAllTimeSerialNumber}/{forYearSerialNumber}', 'NewspapersController@showSelectedNewspaper');
    Route::get('/{localization}/journals/{type}','JournalsController@index');
    Route::get('/{localization}/journals/{type}/{forAllTimeSerialNumber}/{forYearSerialNumber}','JournalsController@showSelectedJournal');
    Route::get('/{localization}/{categorySlug}','CategoryController@index');
    Route::get('/{localization}/{categorySlug}/{newsSlug}', 'NewsController@index');
});

