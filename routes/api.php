<?php

use App\Http\Middleware\Localization;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('v1/register', 'Api\Admin\V1\AuthController@register');
Route::post('v1/login', 'Api\Admin\V1\AuthController@login');

Route::middleware('auth:api')->group(function () {
    Route::post('v1/logout', 'Api\Admin\V1\AuthController@logout');
    Route::apiResource('v1/categories', 'Api\Admin\V1\CategoryController');

    Route::put('v1/news/cover', 'Api\Admin\V1\NewsController@uploadCover');
    Route::put('v1/news/simple-image', 'Api\Admin\V1\NewsController@uploadSimpleImage');

    Route::delete('v1/news/image', 'Api\Admin\V1\NewsController@deleteImage');
    Route::get('v1/news/categories-list', 'Api\Admin\V1\NewsController@getCategoriesList');
    Route::apiResource('v1/news', 'Api\Admin\V1\NewsController');

    Route::apiResource('v1/links', 'Api\Admin\V1\LinkController');
    Route::apiResource('v1/newspapers', 'Api\Admin\V1\NewspaperController');
    Route::apiResource('v1/authors', 'Api\Admin\V1\AuthorController');
    Route::get('v1/dispositions', 'Api\Admin\V1\DispositionController@index');
    Route::get('v1/limits', 'Api\Admin\V1\LimitController@index');
    Route::get('v1/languages', 'Api\Admin\V1\LanguageController@index');
    Route::apiResource('v1/journals', 'Api\Admin\V1\JournalController');
    Route::get('v1/journal_types', 'Api\Admin\V1\JournalTypeController@index');
    Route::apiResource('v1/banners_web', 'Api\Admin\V1\BannerWebController');
    Route::apiResource('v1/medias', 'Api\Admin\V1\MediaController');

    Route::namespace('Api\V1')->prefix('v1/banners')->group(function () {
        Route::get('dispositions', 'BannerDispositionController@index');
        Route::get('limits', 'BannerLimitController@index');
        Route::get('serial_numbers', 'BannerSerialNumberController@index');
    });

    Route::get('v1/site-info/types', 'Api\Admin\V1\SiteInfoTypesController@index');
    Route::apiResource('v1/site-info', 'Api\Admin\V1\SiteInfoController');
});

Route::post('v1/favorites', 'Api\Mobile\V1\FavoritesController@addNewsToFavorites');
Route::get('v1/favorites', 'Api\Mobile\V1\FavoritesController@getFavoriteNewsByDeviceToken');

Route::middleware([Localization::class])->group(function () {
    Route::get('v1/{localization?}', 'Api\Mobile\V1\IndexPageController@getAllData');
    Route::get('v1/{localization}/layout', 'Api\Mobile\V1\LayoutController@getAllData');
    Route::get('v1/{localization}/{categorySlug}', 'Api\Mobile\V1\CategoryPageController@getAllData');
    Route::get('v1/{localization}/{categorySlug}/{newsSlug}', 'Api\Mobile\V1\NewsPageController@getAllData');
});





