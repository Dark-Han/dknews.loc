<?php

namespace App\Repositories;

use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

/**
 * Class NewsPageRepository
 * @package App\Repositories
 */
class NewsPageRepository
{

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getMostPopularNews()
    {
        $news = $this->getGeneratedMainQuery()
            ->orderBy('seen', 'DESC')
            ->limit(10)
            ->get();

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
            ->join('languages', 'news.language_id', '=', 'languages.id')
            ->select(
                'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
            )
            ->where('languages.name', App::getLocale());
        return $mainQuery;
    }
}

?>