<?php

namespace App\Http\Controllers\NewSite;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Repositories\CategoryRepository;
use App\Repositories\NewsPageRepository;
use App\Services\IndexPageService;
use Illuminate\Support\Facades\App;

class IndexController extends Controller
{
    public function index(Request $request, IndexPageService $indexPageService){
        //если был переход по старой ссылке сайта
        //например

        //https://dknews.kz/inner-news.php?id_cat=10%20&&%20id=188734
        if($request->has('id')){
            $newsPageRepository=new NewsPageRepository();
            $news = $newsPageRepository->getById(intval($request->id));
            $route = '/' . App::getLocale() . '/' . $news->category->slug . '/' . $news->slug;
            return redirect($route,301)->with('newsFromOldSiteLink', $news);
        }

        //https://dknews.kz/topics.php?id_cat=10
        if($request->has('id_cat')){
            $categoryPageRepository=new CategoryRepository();
            $category = $categoryPageRepository->getById(intval($request->id_cat));
            if(!is_null($category)){
                $route = '/' . App::getLocale() . '/' . $category->slug;
                return redirect($route,301)->with('categoryFromOldSiteLink', $category);
            }else{
                return abort(404);
            }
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

        // проверка локализации
        if(
            $request->localization==='ru' 
                OR 
                    (
                    !is_null($request->localization)
                    AND
                    !in_array($request->localization,['kz','en','cn'])
                    )
        )
        {
            return redirect('/',301);
        }

        //вынести в сервисный слой
        if(App::getLocale()==='ru'){
            $viewData=$indexPageService->getAllViewData();
        }else if(App::getLocale()==='kz'){
            $viewData=$indexPageService->getAllViewDataInKazakhLanguage();
        }else if(App::getLocale()=='en'){
            $viewData=$indexPageService->getAllViewDataInEnglishLanguage();
        }else if(App::getLocale()=='cn'){
            $viewData=$indexPageService->getAllViewDataInChineseLanguage();
        }
        
        return view('newSite.dknews',$viewData);
    }
}
