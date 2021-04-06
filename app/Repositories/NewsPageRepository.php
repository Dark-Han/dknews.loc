<?php

namespace App\Repositories;

use App\Models\News;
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
     * @param int $id
     * @return News|\Illuminate\Database\Eloquent\Builder|\Illuminate\Database\Eloquent\Model
     */
    public function getById(int $id)
    {
        $news = News::where('id', $id)->firstOrFail();
        $this->increaseNumberOfViews($news);
        return $news;
    }

    /**
     * @param News $news
     */
    private function increaseNumberOfViews(News $news): void
    {
        $news->seen = $news->seen + 1;
        $news->save();
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function getMostPopularNews()
    {
        $news = cache()->remember("newsPageMostPopularNews", now()->addMinutes(24 * 60), function () {
            $news = $this->getGeneratedMainQuery()
                ->orderBy('seen', 'DESC')
                ->limit(10)
                ->get();
            return $news;
        });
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