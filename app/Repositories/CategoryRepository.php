<?php

namespace App\Repositories;

use App\Models\Category;
use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class CategoryRepository
 * @package App\Repositories
 */
class CategoryRepository
{

    /**
     * @param $slug
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsBySlug($slug)
    {
        if ($slug !== 'all') {
            $news = $this->getGenerateMainQueryBySlug($slug)
                ->orderBy('date_st', 'DESC')
                ->paginate(100);
        } else {
            $news = $this->getNewsFromAllCategory();
        }

        return $news;
    }

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    private function getNewsFromAllCategory()
    {
        $news = $this->getGeneratedMainQuery()
            ->orderBy('date_st', 'DESC')
            ->paginate(100);
        return $news;
    }

    /**
     * @param $slug
     * @param $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsBySlugAndPerPageValue($slug, $perPage){
        if ($slug !== 'all') {
            $news = $this->getGenerateMainQueryBySlug($slug)
                ->orderBy('date_st', 'DESC')
                ->paginate($perPage);
        } else {
            $news = $this->getNewsFromAllCategoryByPerPageValue($perPage);
        }

        return $news;
    }

    /**
     * @param $perPage
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNewsFromAllCategoryByPerPageValue($perPage)
    {
        $news = $this->getGeneratedMainQuery()
            ->orderBy('date_st', 'DESC')
            ->paginate($perPage);
        return $news;
    }

    public function getCategoryBySlug($slug)
    {
        if ($slug !== 'all') {
            $nameColumn = CategoryColumnGenerater::getNameColumn();
            $slugColumn = CategoryColumnGenerater::getSlugColumn();
            $category = Category::select("$nameColumn as name", "$slugColumn as slug")
                ->where($slugColumn, $slug)
                ->first();
        } else {
            $category = new \stdClass();
            $category->name = trans('Все новости');
            $category->slug='all';
        }
        return $category;
    }

    /**
     * @param $slug
     * @return \Illuminate\Support\Collection
     */
    public function getTopNewsBySlug($slug){
        if ($slug !== 'all') {
            $news = $this->getGenerateMainQueryBySlug($slug)
                ->orderBy('seen', 'DESC')
                ->limit(10)
                ->get();
        } else {
            $news = $this->getTopNewsFromAllCategories();
        }

        return $news;
    }

    private function getTopNewsFromAllCategories()
    {
        $news = $this->getGeneratedMainQuery()
            ->orderBy('seen', 'DESC')
            ->limit(10)
            ->get();
        return $news;
    }

    /**
     * @param $date
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getArchiveNewsByDate($date){
        $news=$this->getGeneratedMainQuery()
            ->whereDate('date_st',$date)
            ->paginate();
        return $news;
    }

    /**
     * @param $slug
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGenerateMainQueryBySlug($slug){
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $categoryNewsMainQuery=$this->getGeneratedMainQuery()
            ->where("categories.$categorySlugColumn", $slug);
        return $categoryNewsMainQuery;
    }

    /**
     * @return \Illuminate\Database\Query\Builder
     */
    private function getGeneratedMainQuery(){
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $mainQuery=DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->join('languages', 'news.language_id', '=', 'languages.id')
            ->select(
                'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                ,'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
            )
            ->where('languages.name',App::getLocale());
        return $mainQuery;
    }
}

?>