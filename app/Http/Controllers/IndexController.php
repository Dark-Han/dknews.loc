<?php

namespace App\Http\Controllers;

use App\Models\Journal;
use App\Repositories\CategoryRepository;
use App\Repositories\IndexPageRepository;
use App\Repositories\NewsPageRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;

class IndexController extends Controller
{
    public function index(Request $request, IndexPageRepository $indexPageRepository)
    {
        //если был переход по старой ссылке сайта
        //например

        //https://dknews.kz/inner-news.php?id_cat=10%20&&%20id=188734
        if($request->has('id')){
            $newsPageRepository=new NewsPageRepository();
            $news = $newsPageRepository->getById($request->id);
            $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
            return redirect($route,301)->with('newsFromOldSiteLink', $news);
        }

        //https://dknews.kz/topics.php?id_cat=10
        if($request->has('id_cat')){
            $categoryPageRepository=new CategoryRepository();
            $category = $categoryPageRepository->getById($request->id_cat);
            $route = '/' . App::getLocale() . '/' . $category->slug;
            return redirect($route,301)->with('categoryFromOldSiteLink', $category);
        }

        //https://dknews.kz/journals.php?type=belt-and-road
        if (stripos($request->url(),'journals.php')!==false AND $request->has('type')){
            if ($request->type==='silk-road'){
                $route = '/' . App::getLocale() . '/journals/silk-and-road';
            }
            if ($request->type==='belt-and-road'){
                $route = '/' . App::getLocale() . '/journals/belt-and-road';
            }
            return redirect($route,301);
        }

        $topNews = $indexPageRepository->getTopNews();
        $newsFeedSectionNews = $indexPageRepository->getNewsFeedSectionNews();
        $categories = $indexPageRepository->getAllCategories();
        $specificCategories = $indexPageRepository->getSpecificCategories();
        $mediaCategories = $indexPageRepository->getMediaCategoriesWithNews();
        $infographicsNews = $indexPageRepository->getInfographicsNews();
        $mediaPartners = $indexPageRepository->getMediaPartners();
        $silkAndRoadNews = $indexPageRepository->getSilkRoadNews();
        $silkAndRoadJournal = $indexPageRepository->getSilkAndRoadJournal();
        $beltAndRoadJournal = $indexPageRepository->getBeltAndRoadJournal();

        $pageTitle = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return view('index', compact(
                'topNews'
                , 'newsFeedSectionNews'
                , 'categories'
                , 'specificCategories'
                , 'mediaCategories'
                , 'infographicsNews'
                , 'mediaPartners'
                , 'silkAndRoadNews'
                , 'silkAndRoadJournal'
                , 'beltAndRoadJournal'
                ,'pageTitle'
            )
        );
    }
}