<?php

namespace App\Repositories;

use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\DB;

class ChinaDayliRssRepository{

    public function getNews(){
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
            ->whereIn('category_id',[22,27])
            ->orderBy('date_st', 'DESC')
            ->limit(100)
            ->get();
        return $news;
    }

}

?>