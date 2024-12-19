<?php

use App\Http\Middleware\Localization;
use Illuminate\Support\Facades\Route;

//Админка
Route::get('/login', 'AuthController@login')->name('login');
Route::get('/generate-window-to-china-document', 'NewSite\DocumentsController@generateWindowToChinaDocument');
//Route::get('/register','AuthController@register');

Route::get('/admin', 'Admin\MainController@index')->middleware('auth:api');
Route::get('/admin/{any}', 'Admin\MainController@index')->where('any', '.*')->middleware('auth:api');

Route::get('/about-us', 'NewSite\SiteInfoController@aboutAs')->name('aboutAsPage');
Route::get('/contacts', 'NewSite\SiteInfoController@contacts')->name('contactsPage');
Route::get('/advertising', 'NewSite\SiteInfoController@advertising')->name('advertisingPage');

Route::get('/china_dayli/parse', 'ChinaDayliController@parse');
Route::get('/china_dayli/get_parsed_news', 'ChinaDayliController@getParsedNews');
Route::get('/china-daily/rss-news', 'ChinaDayliController@getRss');

Route::get('/amplifer', 'AmpliferController@index');

Route::get('/json/mail-ru', 'NewSite\MailRuController@generateJson');

//предпросмотр
Route::post('/preview/store', 'NewSite\PreviewController@store');
Route::get('/preview/{id}', 'NewSite\PreviewController@index');

//
Route::get('/write-last-most-popular-news-to-json-file', 'NewSite\NewsController@writeMostPopularNewsToJsonFile');

Route::get('/tvbricks/parse-xml', 'NewSite\TvbricksController@parse');

Route::middleware([Localization::class])->group(function () {
    //получение новостей по странично
    Route::get('/category/getNewsByPage', 'NewSite\CategoryController@getNewsByPage');
    Route::get('/tag/getNewsByPage', 'NewSite\TagController@getNewsByPage');
    Route::get('/author/getNewsByPage', 'NewSite\AuthorController@getNewsByPage');

    Route::get('/{localization}/search/getNewsByPage', 'NewSite\SearchController@getNewsByPage');
    Route::get('/{localization}/search', 'NewSite\SearchController@index')->name('searchPage');
    Route::get('/{localization}/gsearch', 'NewSite\SearchController@gindex')->name('searchPage');

    Route::get('/{localization?}', 'NewSite\IndexController@index')->name('indexPage');

    Route::get('/{localization}/authors/{authorName}', 'NewSite\AuthorController@index')->name('authorPage');
    Route::get('/{localization}/tags/{tag}', 'NewSite\TagController@index')->name('tagsPage');

    Route::get('/{localization}/newspapers-archive', 'NewSite\NewspapersController@index')->name('newspapersPage');
    Route::get(
        '/{localization}/newspapers-archive/{forAllTimeSerialNumber}/{forYearSerialNumber}',
        'NewSite\NewspapersController@showSelectedNewspaper'
    );

    Route::get('/{localization}/journals/{type}', 'NewSite\JournalsController@index')->name('journalsPage');
    Route::get(
        '/{localization}/journals/{type}/{forAllTimeSerialNumber}/{forYearSerialNumber}',
        'NewSite\JournalsController@showSelectedJournal'
    );

    Route::get('/{localization}/{categorySlug}', 'NewSite\CategoryController@index')->name('categoryPage');


    Route::get('/{localization}/{categorySlug}/{newsSlug}', 'NewSite\NewsController@index')->name('newsPage');
});


// Route::get('/search/getNewsByPage','SearchController@getNewsByPage');
// Route::get('/search/{searched?}','SearchController@index');

Route::get('/banner/click', 'BannerController@click');


//парсеры
// Route::get('/parse','ParserController@parse');
Route::get('/parse-weather', 'ParserController@parseWeather');
Route::get('/parse-stock-indices', 'ParserController@parseStockIndices');
Route::get('/parse-currency', 'ParserController@parseCurrency');
Route::get('/parse-oil', 'ParserController@parseOil');
Route::get('/parse-gold', 'ParserController@parseGold');

//архивные новости
Route::get('/archive/{date}', 'ArchiveNewsController@index');

//получение новостей по странично
// Route::get('/category/getNewsByPage','CategoryController@getNewsByPage');

//
Route::get('/not-russian-news', 'NotRussianNewsController@index');

//Трансфер данных со сторого сайта
Route::get('/transfer', 'RealDataTransferController@transfer');

//
Route::get('/scrolledNextNews', 'NewsController@getScrolledNextNews');

//
// Route::get('/about-us','SiteInfoController@aboutAs');
// Route::get('/contacts','SiteInfoController@contacts');
// Route::get('/legal-information','SiteInfoController@legalInformation');
// Route::get('/advertising','SiteInfoController@advertising');


//Фронт
// Route::middleware([Localization::class])->group(function () {
//     Route::get('/last-newspaper/{id}','NewspapersController@showLastNewspaper');

//     Route::get('/{localization?}', 'IndexController@index');
//     Route::get('/{localization}/newspapers-archive', 'NewspapersController@index');
//     Route::get('/{localization}/newspapers-archive/{forAllTimeSerialNumber}/{forYearSerialNumber}', 'NewspapersController@showSelectedNewspaper');
//     Route::get('/{localization}/journals/{type}','JournalsController@index');
//     Route::get('/{localization}/journals/{type}/{forAllTimeSerialNumber}/{forYearSerialNumber}','JournalsController@showSelectedJournal');
//     Route::get('/{localization}/{categorySlug}','CategoryController@index');
//     Route::get('/{localization}/{categorySlug}/{newsSlug}', 'NewsController@index');
// });

