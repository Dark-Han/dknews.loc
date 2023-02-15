<?php

namespace App\Repositories;

use App\DTO\CategoriesWithNewsParamsDTO;
use App\Models\Category;
use App\Models\Journal;
use App\Models\Media;
use App\Services\CategoryColumnGenerater;
use Carbon\Carbon;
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
        // $this->categoriesWithNews = $this->setCategoriesWithNews();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getTopNews()
    {
        $topNews = cache()->remember("topNews-1" . App::getLocale(), now()->addMinutes(1), function () {
            if(App::getLocale()==='en' OR App::getLocale()==='cn'){
                $topNewsCountMustBe = 13;
            }else{
                $topNewsCountMustBe = 5;
            }
            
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
        });
        return $topNews;
    }

    /**
     * @param $dispositionIds
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGeneratedQueryFromDispositionIdArr($dispositionIds)
    {
        if(App::getLocale()==='cn'){
            $fromDate=now()->subMonth(6);
        }
        else{
            $fromDate=now()->subDays(7);
        }

        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoriesNameColumn = CategoryColumnGenerater::getNameColumn();
        $query = DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select(
                'news.id'
                ,'news.cover2'
                , 'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , 'news.language_id'
                , "categories.$categorySlugColumn as categorySlug"
                , "categories.$categoriesNameColumn as categoryName"
            )
            ->whereIn('news.disposition_id', $dispositionIds)
            ->where('news.language_id', App::getLocale())
            ->where('news.date_st', '<=', now())
            ->where('news.date_st', '>=', $fromDate)
            ->orderBy('date_st', 'DESC');
        return $query;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getNewsFeedSectionNews()
    {
        if(App::getLocale()==='cn'){
            $fromDate=now()->subMonth(6);
        }
        else{
            $fromDate=now()->subDays(7);
        }

        $news = cache()->remember("newsFeedSection" . App::getLocale(), now()->addMinutes(1), function () use ($fromDate){
            $categorySlug = CategoryColumnGenerater::getSlugColumn();
            $news = DB::table('news')
                ->join('categories', 'news.category_id', '=', 'categories.id')
                ->select('news.cover2','news.cover1', 'news.title', 'news.seen', 'news.slug', 'news.date_st', "categories.$categorySlug as categorySlug")
                ->where('news.language_id', App::getLocale())
                ->orderBy('date_st', 'DESC')
                ->where('news.date_st', '<=', now())
                ->where('news.date_st', '>=', $fromDate)
                ->limit(20)
                ->get();
            return $news;
        });
        return $news;
    }

    public function getMostPopularNewsForLastThreeDays(){
        if(App::getLocale()==='cn'){
            $fromDate=now()->subMonth(6);
        }
        else{
            $fromDate=now()->subDays(3);
        }

        $news = cache()->remember("mostPopularNewsForLastThreeDays" . App::getLocale(), now()->addMinutes(1), function () use ($fromDate){
            $categorySlug = CategoryColumnGenerater::getSlugColumn();
            $news = DB::table('news')
                ->join('categories', 'news.category_id', '=', 'categories.id')
                ->select('news.cover2','news.cover1', 'news.title', 'news.seen', 'news.slug', 'news.date_st', "categories.$categorySlug as categorySlug")
                ->where('news.language_id', App::getLocale())
                ->where('news.date_st', '<=', now())
                ->where('date_st', '>=', $fromDate)
                ->orderBy('seen', 'DESC')
                ->limit(10)
                ->get();
            return $news;
        });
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
     * @return Media[]|\Illuminate\Database\Eloquent\Collection
     */
    public function mediaPartners()
    {
        $mediaPartners = cache()->remember("mediaPartners1", now()->addMinutes(90), function () {
            $mediaPartners = Media::all();
            return $mediaPartners;
        });
        return $mediaPartners;
    }

    /**
     * @return mixed
     */
    public function getAllCategories()
    {
        return $this->categoriesWithNews;
    }

    /**
     * @return mixed
     */
    public function getSpecificCategories()
    {
        return $this->categoriesWithNews
            ->whereIn('id', [78,19, 27, 73,75]);
    }

    /**
     * @return mixed
     */
    public function getMediaCategoriesWithNews()
    {
        return $this->categoriesWithNews
            ->whereIn('id', [68, 69]);
    }

    /**
     * @return mixed
     */
    public function getInfographicsNews()
    {
        return $this->categoriesWithNews
            ->where('id', 64)->first();
    }

    /**
     * @return mixed
     */
    public function getSilkRoadNews()
    {
        // return $this->categoriesWithNews
        //     ->where('id', 20)->first();
        return $this->selectCategoryWithNews(20);
    }

    
    public function getXinhuaInKazakh(){
        // return $this->categoriesWithNews
        //     ->where('id', 72)->first();
            return $this->selectCategoryWithNews(72);
    }

    public function worldsNews(){
        // return $this->categoriesWithNews
        //     ->where('id', 81)->first();
            return $this->selectCategoryWithNews(81);
    }
    /**
     * @return mixed
     * @throws \Exception
     */
    public function getSilkAndRoadJournal()
    {
        $journal = cache()->remember("silkAndRoadLastJournal-" . App::getLocale(), now()->addMinutes(60), function () {
            $journal = Journal::where('journal_type_id', 2)
                ->orderBy('id', 'DESC')
                ->first();
            return $journal;
        });

        return $journal;
    }

    /**
     * @return mixed
     * @throws \Exception
     */
    public function getBeltAndRoadJournal()
    {
        $journal = cache()->remember("beltAndRoadLastJournal-" . App::getLocale(), now()->addMinutes(60), function () {
            $journal = Journal::where('journal_type_id', 1)
                ->orderBy('id', 'DESC')
                ->first();
            return $journal;
        });

        return $journal;
    }

    public function getOneBeltOneWayJournal(){
        $journal = cache()->remember("oneBeltOneWay-" . App::getLocale(), now()->addMinutes(60), function () {
            $journal = Journal::where('journal_type_id', 3)
                ->orderBy('id', 'DESC')
                ->first();
            return $journal;
        });

        return $journal;
    }

    public function getWindowToChinaCategory(){
        // return $this->categoriesWithNews
        //     ->where('id', 19)->first();
            return $this->selectCategoryWithNews(19);
    }

    public function getReadInTheIssueCategory(){
        // return $this->categoriesWithNews
        //     ->where('id', 27)->first();
            return $this->selectCategoryWithNews(27);
    }

    /**
     * @return mixed
     */
    private function setCategoriesWithNews()
    {
        $categories = cache()->remember("categoriesWithNews-" . App::getLocale(), now()->addMinutes(1), function () {
            $categoryName = CategoryColumnGenerater::getNameColumn();
            $categorySlug = CategoryColumnGenerater::getSlugColumn();
            $categories = Category::
            select("id", "$categoryName as name", "$categorySlug as slug")
                ->orderBy('serial_number_web', 'ASC')
                ->get();
                // dd($categories->toArray());
            foreach ($categories as $i=>$category) {
                $category->load([
                    'news' => function ($query) {
                        return $query
                            ->select(
                                'id'
                                , 'title'
                                , 'date_st'
                                , 'seen'
                                , 'cover2'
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
                
                if($category->news->isEmpty()){
                    $categories->forget($i);
                }
            }
            return $categories;
        });
        return $categories;
    }

    private function selectCategoryWithNews(int $categoryId){
        $category = cache()->remember("categoryWithNews-$categoryId", now()->addMinutes(1), function () use ($categoryId){
        $categoryName = CategoryColumnGenerater::getNameColumn();
        $categorySlug = CategoryColumnGenerater::getSlugColumn();
        $category = Category::
            select("id", "$categoryName as name", "$categorySlug as slug")
                ->with(['news'=>function ($query) use ($categoryId){
                    return $query
                        ->select(
                            'id'
                            , 'title'
                            , 'date_st'
                            , 'seen'
                            , 'cover2'
                            , 'cover1'
                            , 'slug'
                            , 'category_id'
                        )
                        ->orderBy('date_st', 'DESC')
                        ->where('date_st', '<=', now())
                        ->where('language_id', App::getLocale())
                        ->limit(5);
                }
                        ])
                ->where('id',$categoryId)
                ->first();
        
                return $category;
            });

            return $category;
    }

}


?>