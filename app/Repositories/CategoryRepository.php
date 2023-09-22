<?php

namespace App\Repositories;

use App\Models\Category;
use App\Services\CategoryColumnGenerater;
use Carbon\Carbon;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;
use App\Models\News;

/**
 * Class CategoryRepository
 * @package App\Repositories
 */
class CategoryRepository
{
    public function getAmpliferNews(){
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $news = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select(
                'news.cover2'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                ,'language_id',
                'text'
                , "categories.$categorySlugColumn as categorySlug"
            )
            ->where('news.date_st', '<=', now())
            ->orderBy('date_st', 'DESC')
            ->limit(10)
            ->get();
        return $news;
    }

    public function getYandexRssNews(){
        $news=$this->getRssMainQuery()
            ->whereNotIn('news.category_id',[19,27,71])
            ->get();
        return $news;
    }

    public function getNewsForRss(){
        $news = $this->getRssMainQuery()
            ->get();
        return $news;
    }

    private function getRssMainQuery(){
        return DB::table('news')
        ->join('categories', 'news.category_id', '=', 'categories.id')
        ->select(
            'news.id'
            ,'news.cover1'
            ,'news.cover2'
            ,'news.cover_initial'
            , 'news.title'
            , 'news.seen'
            , 'news.slug'
            , 'news.date_st'
            ,'language_id'
            ,'text'

            ,'categories.name_ru as categoryName_ru'
            ,'categories.name_kz as categoryName_kz'
            ,'categories.name_en as categoryName_en'
            ,'categories.name_cn as categoryName_cn'

            ,'categories.slug_ru as categorySlug_ru'
            ,'categories.slug_kz as categorySlug_kz'
            ,'categories.slug_en as categorySlug_en'
            ,'categories.slug_cn as categorySlug_cn'
        )
        ->where('news.date_st', '<=', now())
        ->where('news.language_id','ru')
        ->orderBy('date_st', 'DESC')
        ->limit(50);
    }
    /**
     * @param $slug
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsBySlug($slug)
    {
        if ($slug !== 'all') {
            $news = cache()->remember("news-$slug-" . App::getLocale(), now()->addMinutes(1), function () use ($slug) {
                $news = $this->getGeneratedMainQueryBySlugWithDateStTillNow($slug)
                    ->orderBy('date_st', 'DESC')
                    ->paginate(102);
                return $news;
            });
        } else {
            $news = cache()->remember("news-$slug-" . App::getLocale(), now()->addMinutes(1), function () use ($slug) {
                $news = $this->getNewsFromAllCategory();
                return $news;
            });
        }

        return $news;
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    private function getNewsFromAllCategory()
    {
        $news = $this->getGeneratedMainQueryWithDateStTillNow()
            ->orderBy('date_st', 'DESC')
            ->paginate(102);
        return $news;
    }

    /**
     * @param $slug
     * @param $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsBySlugAndPerPageValue($slug, $perPage, $page)
    {
        //страница начинается с 0
        //до показа по странично было выведено 102 новости
        $offset=102+($page*$perPage);
        if ($slug !== 'all') {
            $news = cache()->remember("news-$slug-per-$page-" . App::getLocale(),
                now()->addMinutes(1),
                function () use ($slug, $offset, $perPage) {
                    $news = $this->getGeneratedMainQueryBySlugWithDateStTillNow($slug)
                        ->orderBy('date_st', 'DESC')
                        ->offset($offset)
                        ->limit($perPage)
                        ->get();
                    return $news;
                });
        } else {
            $news = cache()->remember("news-$slug-per-$page-" . App::getLocale(),
                now()->addMinutes(1),
                function () use ($offset,$perPage) {
                    $news = $this->getGeneratedMainQueryWithDateStTillNow()
                        ->orderBy('date_st', 'DESC')
                        ->offset($offset)
                        ->limit($perPage)
                        ->get();
                    return $news;
                });
        }
        return $news;
    }

    /**
     * @param $slug
     * @return \Illuminate\Database\Eloquent\Model|\Illuminate\Database\Query\Builder|object|\stdClass|null
     */
    public function getCategoryBySlug($slug)
    {
        if ($slug !== 'all') {
            $category = cache()->remember("category-$slug-" . App::getLocale(), now()->addMinutes(24 * 60), function () use ($slug) {
                $nameColumn = CategoryColumnGenerater::getNameColumn();
                $slugColumn = CategoryColumnGenerater::getSlugColumn();
                $category = Category::select("id","$nameColumn as name", "$slugColumn as slug")
                    ->where($slugColumn, $slug)
                    ->firstOrFail();
                return $category;
            });
        } else {
            $category = new \stdClass();
            $category->name = trans('list.Все новости');
            $category->slug = 'all';
        }
        return $category;
    }

    public function getById($categoryId){
        $category = cache()->remember("category-$categoryId-".App::getLocale(), now()->addMinutes(24 * 60), function () use ($categoryId) {
            $nameColumn = CategoryColumnGenerater::getNameColumn();
            $slugColumn = CategoryColumnGenerater::getSlugColumn();
            $category = Category::select("id","$nameColumn as name", "$slugColumn as slug")
                ->where('id', $categoryId)
                ->first();
            return $category;
        });
        return $category;
    }
    /**
     * @param $slug
     * @return \Illuminate\Support\Collection
     */
    public function getTopNewsBySlug($slug)
    {
        $news = cache()->remember("mostPopularNews-".App::getLocale(), now()->addMinutes(60), function () use ($slug) {
            // if ($slug !== 'all') {
            //     $news = $this->getGenerateMainQueryBySlug($slug)
            //         ->orderBy('seen', 'DESC')
            //         ->where('news.date_st','>=',Carbon::now()->subHours(24))
            //         ->limit(10)
            //         ->get();
            // } else {
                $news = $this->getTopNewsFromAllCategories();
            // }
            return $news;
        });
        return $news;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    private function getTopNewsFromAllCategories()
    {
        if(App::getLocale()==='cn' OR App::getLocale()==='en'){
            $hours=24*10;
        }else{
            $hours=24;
        }

        $news = $this->getGeneratedMainQuery()
            ->orderBy('seen', 'DESC')
            ->where('date_st','>=',Carbon::now()->subHours($hours))
            ->limit(5)
            ->get();
        return $news;
    }

    /**
     * @param $date
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getArchiveNewsByDate($date)
    {
        $news = $this->getGeneratedMainQuery()
            ->whereDate('date_st', $date)
            ->paginate();
        return $news;
    }

    /**
     * @return array
     */
    public function getCategoriesWithMostPopularNews()
    {
        $categoriesWithMostPopularNews = cache()->remember('categoriesWithMostPopularNews-'.App::getLocale(), now()->addMinutes(90), function () {
            $slugColumn = CategoryColumnGenerater::getSlugColumn();
            $nameColumn = CategoryColumnGenerater::getNameColumn();
            $categories = Category::select('id', "$nameColumn as name", "$slugColumn as slug")
                ->get();
            $categoriesWithMostPopularNews = $this->loadMostPopularNewsToCategories($categories);
            return $categoriesWithMostPopularNews;
        });
        return $categoriesWithMostPopularNews;
    }

    /**
     * @param $categories
     * @return array
     */
    private function loadMostPopularNewsToCategories($categories)
    {
        $categoriesWithMostPopularNews = [];
        foreach ($categories as $category) {
            $categoriesWithMostPopularNews[] = $category->load(
                [
                    'news' => function ($query) {
                        return $query
                            ->select('id', 'title', 'cover2','cover1', 'date_st', 'seen', 'category_id', 'slug')
                            ->where('language_id', App::getLocale())
                            ->orderBy('seen', 'DESC')
                            ->limit(1);
                    }
                ]
            );
        }
        return $this->getSortedPopularNews($categoriesWithMostPopularNews);
    }

    /**
     * @param $categories
     * @return array
     */
    private function getSortedPopularNews($categories)
    {
        $categoriesWithMostPopularNews = [];
        foreach ($categories as $category) {
            if (!isset($category->news[0])) {
                continue;
            }
            $seen = $category->news[0]->seen;
            if (isset($categoriesWithMostPopularNews[$seen])) {
                $seen += 1;
            }
            $categoriesWithMostPopularNews[$seen] = $category;
        }
        return $categoriesWithMostPopularNews;
    }

    public function getGeneratedMainQueryBySlugWithDateStTillNow($slug){
        return $this->getGenerateMainQueryBySlug($slug)
            ->where('news.date_st','<=',now());
    }
    /**
     * @param $slug
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGenerateMainQueryBySlug($slug)
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoryNewsMainQuery = $this->getGeneratedMainQuery()
            ->where("categories.$categorySlugColumn", $slug);
        return $categoryNewsMainQuery;
    }

    private function getGeneratedMainQueryWithDateStTillNow(){
        return $this->getGeneratedMainQuery()
            ->where('news.date_st', '<=', now());
    }
    /**
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGeneratedMainQuery()
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoryNameColumn = CategoryColumnGenerater::getNameColumn();
        $mainQuery = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select(
                'news.id'
                ,'news.cover2'
                ,'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
                , "categories.$categoryNameColumn as categoryName"
            )
            ->where('news.language_id', App::getLocale());
        return $mainQuery;
    }

}

?>
