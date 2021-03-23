<?php

namespace App\Repositories;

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
        $news = $this->getGenerateMainQueryBySlug($slug)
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
        $news = $this->getGenerateMainQueryBySlug($slug)
            ->orderBy('date_st', 'DESC')
            ->paginate($perPage);
        return $news;
    }
    /**
     * @param $slug
     * @return \Illuminate\Support\Collection
     */
    public function getTopNewsBySlug($slug){
        $news=$this->getGenerateMainQueryBySlug($slug)
            ->orderBy('seen','DESC')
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