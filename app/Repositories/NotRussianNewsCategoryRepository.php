<?php

namespace App\Repositories;

use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class NotRussianNewsCategoryRepository
 * @package App\Repositories
 */
class NotRussianNewsCategoryRepository
{

    /**
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function getNews()
    {
        $news = $this->getGeneratedMainQuery()
            ->where('language_id', '!=', 'ru')
            ->paginate(100);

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
                'news.cover'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
            );
        return $mainQuery;
    }

}

?>