<?php

namespace App\Repositories;

use App\Models\News;
use App\Services\CategoryColumnGenerater;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class NewsPageRepository
 * @package App\Repositories
 */
class NewsPageRepository
{

    /**
     * @param int $id
     * @return News|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model
     */
    public function getById(int $id)
    {
//        $news = cache()->remember("news-$id-".App::getLocale(),
//                now()->addMinutes(5),
//                function () use ($id){
                $categorySlug = CategoryColumnGenerater::getSlugColumn();
                $categoryName=CategoryColumnGenerater::getNameColumn();
                $news = News::where('id', $id)
                    ->with([
                        'category' => function ($query) use ($categorySlug,$categoryName) {
                            return $query->select('id', "$categorySlug as slug","$categoryName as name");
                        },
                        'author' => function ($query){
                            return $query->select('id','name');
                        }
                    ])
                    ->firstOrFail();
//                return $news;
//            });
        $this->increaseNumberOfViews($news);
        return $news;
    }

    public function getNextNewsFrom($dateSt,int $categoryId)
    {
        $categorySlug = CategoryColumnGenerater::getSlugColumn();
        $news = News::where('date_st', '<', $dateSt)
            ->where('category_id',$categoryId)
            ->where('date_st', '<', now())
            ->with([
                'category' => function ($query) use ($categorySlug) {
                    return $query->select('id', "$categorySlug as slug");
                }
            ])
            ->orderBy('date_st','DESC')
            ->firstOrFail();
        $this->increaseNumberOfViews($news);
        return $news;
    }

    public function getMostPopularNewsLinksDependingOn($lastHours,$locale){
        $categorySlug = CategoryColumnGenerater::getSlugColumn();
        $news = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->selectRaw("CONCAT('https://dknews.kz/',news.language_id,'/',categories.$categorySlug,'/',news.slug) as link")
            ->where('news.language_id', $locale)
            ->where('date_st', '>=', Carbon::now()->subHours($lastHours))
            ->orderBy('seen', 'DESC')
            ->limit(5)
            ->get();
        return $news;
    }
    /**
     * @param News $news
     */
    private function increaseNumberOfViews(News $viewedNews): void
    {
        $news=News::find($viewedNews->id);
        $news->seen=(int)$news->seen+1;
        $news->timestamps=false;
        $news->save();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getMostPopularNewsOfCategory($categoryId=null)
    {
        if(App::getLocale()==='cn' OR App::getLocale()==='en'){
            $hours=24*10;
        }else{
            $hours=24;
        }

        $news = cache()->remember("mostPopularNews-" . App::getLocale(), now()->addMinutes(60),
            function () use ($hours){
            $news = $this->getGeneratedMainQuery()
                ->orderBy('seen', 'DESC')
                ->limit(5)
                ->where('news.date_st','>=',Carbon::now()->subHours($hours))
                ->get();
            return $news;
        });
        return $news;
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGeneratedMainQuery()
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $mainQuery = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select(
                'news.cover2'
                , 'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
            )
            ->where('news.language_id', App::getLocale());
        return $mainQuery;
    }
}

?>