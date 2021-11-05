<?php

namespace App\Repositories;

use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\DB;

class SearchRepository
{

    public function getNewsBy(string $searched)
    {
        $news = $this->getGeneratedMainQuery()
            ->where('title', 'like', "%$searched%")
            ->limit(100)
            ->orderBy('date_st','DESC')
            ->get();
        return $news;
    }

    public function getNewsPerPageBy(string $searched, $page)
    {
        $offset=100+($page*20);
        $news = $this->getGeneratedMainQuery()
            ->where('title', 'like', "%$searched%")
            ->offset($offset)
            ->limit(20)
            ->orderBy('date_st','DESC')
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
            ->select(
                'news.cover2'
                , 'news.cover1'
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