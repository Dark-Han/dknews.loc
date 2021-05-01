<?php

namespace App\Repositories;

use App\DTO\CategoriesWithNewsParamsDTO;
use App\Models\Category;
use App\Models\Media;
use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class IndexPageRepository
 * @package App\Repositories
 */
class IndexPageRepository
{

    /**
     * @var mixed
     */
    private $categoriesWithNews;

    /**
     * IndexPageRepository constructor.
     */
    public function __construct()
    {
        $this->categoriesWithNews=$this->setCategoriesWithNews();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getTopNews()
    {
        $topNewsCountMustBe = 6;
        $topNews = $this->getGeneratedQueryFromDispositionIdArr([2])
            ->limit($topNewsCountMustBe)
            ->get();

        if ($topNewsCountMustBe > count($topNews)) {
            $limit = $topNewsCountMustBe - count($topNews);
            $newsFromOtherDispositions = $this->getGeneratedQueryFromDispositionIdArr([1, 3])
                ->limit($limit)
                ->get();
            $topNews = $topNews->merge($newsFromOtherDispositions);
        }
        return $topNews;
    }

    /**
     * @param $dispositionIds
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGeneratedQueryFromDispositionIdArr($dispositionIds)
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoriesNameColumn = CategoryColumnGenerater::getNameColumn();
        $query = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select('news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , "categories.$categorySlugColumn as categorySlug"
                , "categories.$categoriesNameColumn as categoryName"
            )
            ->whereIn('news.disposition_id', $dispositionIds)
            ->where('news.language_id', App::getLocale())
            ->where('news.date_st','<=',now())
            ->orderBy('date_st', 'DESC');
        return $query;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getNewsFeedSectionNews()
    {
        $categorySlug = CategoryColumnGenerater::getSlugColumn();
        $news = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select('news.cover1', 'news.title', 'news.seen', 'news.slug', 'news.date_st', "categories.$categorySlug as categorySlug")
            ->where('news.language_id', App::getLocale())
            ->orderBy('date_st', 'DESC')
            ->where('date_st','<=',now())
            ->limit(20)
            ->get();
        return $news;
    }

    /**
     * @return Media[]|\Illuminate\Database\Eloquent\Collection
     */
    public function getMediaPartners()
    {
        $mediaPartners = cache()->remember("indexPageMediaPartners", now()->addMinutes(90), function () {
            $mediaPartners = Media::all()->groupBy('size_id');
            return $mediaPartners;
        });
        return $mediaPartners;
    }

    /**
     * @return mixed
     */
    public function getAllCategories(){
        return $this->categoriesWithNews;
    }

    /**
     * @return mixed
     */
    public function getSpecificCategories(){
        return $this->categoriesWithNews
            ->whereIn('id',[19,27,73]);
    }

    /**
     * @return mixed
     */
    public function getMediaCategoriesWithNews(){
        return $this->categoriesWithNews
            ->whereIn('id',[68,69]);
    }

    /**
     * @return mixed
     */
    public function getInfographicsNews(){
        return $this->categoriesWithNews
            ->where('id',64)->first();
    }

    /**
     * @return mixed
     */
    public function getSilkRoadNews(){
        return $this->categoriesWithNews
            ->where('id',20)->first();
    }
    /**
     * @return mixed
     */
    private function setCategoriesWithNews()
    {
        $categories = cache()->remember("categoriesWithNews-".App::getLocale(), now()->addMinutes(1), function () {
            $categoryName = CategoryColumnGenerater::getNameColumn();
            $categorySlug = CategoryColumnGenerater::getSlugColumn();
            $categories = Category::
            select("id", "$categoryName as name", "$categorySlug as slug")
                ->orderBy('id', 'DESC')
                ->get();
            foreach ($categories as $category) {
                $category->load([
                    'news' => function ($query) {
                        return $query
                            ->select(
                                'id'
                                , 'title'
                                , 'date_st'
                                , 'seen'
                                , 'cover1'
                                , 'slug'
                                , 'category_id'
                            )
                            ->orderBy('date_st', 'DESC')
                            ->where('date_st', '<=', now())
                            ->where('language_id', App::getLocale())
                            ->limit(5);
                    }
                ]);
            }
            return $categories;
        });
        return $categories;
    }

}


?>