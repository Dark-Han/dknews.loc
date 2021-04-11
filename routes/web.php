<?php

use App\Http\Middleware\Localization;
use Illuminate\Support\Facades\Route;

//Админка
Route::get('/admin', 'Admin\MainController@index');

Route::get('/admin/{any}', 'Admin\MainController@index')->where('any', '.*');

Route::get('/search/getNewsByPage','SearchController@getNewsByPage');
Route::get('/search/{searched?}','SearchController@index');

Route::get('/banner/click', 'BannerController@click');

Route::get('/china_dayli/parse','ChinaDayliController@parse');
Route::get('/china_dayli/get_parsed_news','ChinaDayliController@getParsedNews');
//парсеры
Route::get('/parse','ParserController@parse');

//архивные новости
Route::get('/archive/{date}','ArchiveNewsController@index');

//получение новостей по странично
Route::get('/category/getNewsByPage','CategoryController@getNewsByPage');

//
Route::get('/not-russian-news','NotRussianNewsController@index');

//Трансфер данных со сторого сайта
Route::get('/transfer','RealDataTransferController@transfer');

//Фронт
Route::middleware([Localization::class])->group(function () {
    Route::get('/last-newspaper','NewspapersController@showLastNewspaper');

    Route::get('/{localization?}', 'IndexController@index');
    Route::get('/{localization}/newspapers-archive', 'NewspapersController@index');
    Route::get('/{localization}/journals/{type}','JournalsController@index');
    Route::get('/{localization}/{categorySlug}','CategoryController@index');
    Route::get('/{localization}/{categorySlug}/{newsSlug}', 'NewsController@index');
});

