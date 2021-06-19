<?php

namespace App\Repositories;

use App\Services\CategoryColumnGenerater;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class SiteInfoPageRepository
{

    public function getMostPopularNews()
    {
        $categorySlugColumn = CategoryColumnGenerater::getSlugColumn();
        $news=DB::table('news')
            ->join('categories', 'news.category_id', '=', 'categories.id')
            ->select(
                'news.cover1'
                , 'news.title'
                , 'news.seen'
                , 'news.slug'
                , 'news.date_st'
                , "categories.$categorySlugColumn as categorySlug"
            )
            ->where('news.language_id', App::getLocale())
            ->orderBy('seen','DESC')
            ->limit(10)
            ->get();
        return $news;
    }


}


?>