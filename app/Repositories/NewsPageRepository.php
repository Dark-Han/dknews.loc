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
    /**
     * @param News $news
     */
    private function increaseNumberOfViews(News $news): void
    {
        News::where('id',$news->id)
            ->update([
                'seen' => DB::raw('seen+1')
            ]);
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getMostPopularNewsOfCategory($categoryId)
    {
        $news = cache()->remember("newsPageMostPopularNews-" . App::getLocale(), now()->addMinutes(5),
            function () use ($categoryId) {
            $news = $this->getGeneratedMainQuery()
                ->orderBy('seen', 'DESC')
                ->limit(10)
                ->where('category_id', $categoryId)
                ->where('news.date_st','>=',Carbon::now()->subMonth())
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